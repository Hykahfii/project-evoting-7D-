<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Election;
use App\Models\Package;
use App\Models\Vote;
use App\Models\VoterToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ElectionRoomController extends Controller
{
    private function resolveElection(Request $request): ?Election
    {
        // 1. Jika masuk lewat Gerbang Token (Peserta 1x pakai atau Token Panitia)
        if ($request->session()->has('voting_role') && $request->session()->has('election_id')) {
            return Election::with(['package', 'candidates'])->find($request->session()->get('election_id'));
        }

        // 2. Jika login sebagai Panitia -> strictly hanya pemilihan miliknya sendiri (tidak jatuh ke sekolah lain)
        if (Auth::check() && Auth::user()->isPanitia()) {
            $own = Auth::user()->activeElection();
            return $own ? $own->load(['package', 'candidates']) : null;
        }

        // 3. Jika login sebagai Super Admin -> bisa pantau pemilihan aktif (atau via ?election_id=)
        if (Auth::check() && Auth::user()->isSuperAdmin()) {
            $id = $request->query('election_id');
            if ($id) {
                return Election::with(['package', 'candidates'])->find($id);
            }
            return Election::with(['package', 'candidates'])
                ->where('is_active', true)
                ->latest('id')
                ->first();
        }

        // 4. Pengunjung umum (mis. membuka /hasil sebelum login) -> metadata umum saja, angka suara tetap terkunci
        return Election::with(['package'])
            ->where('is_active', true)
            ->latest('id')
            ->first();
    }

    public function kandidat(Request $request)
    {
        $election = $this->resolveElection($request);
        $candidates = $election ? $election->candidates : collect();
        $votingRole = $request->session()->get('voting_role');
        $isPanitiaLogin = Auth::check() && Auth::user()->canViewLiveResults();

        return view('landing.kandidat', compact('election', 'candidates', 'votingRole', 'isPanitiaLogin'));
    }

    public function bilikSuara(Request $request)
    {
        $election = $this->resolveElection($request);
        $votingRole = $request->session()->get('voting_role');

        if (!$votingRole && Auth::check() && Auth::user()->isPanitia()) {
            if (!$election) {
                return redirect()->route('panitia.paslon.index')
                    ->with('info', 'Pilih dan aktifkan paket terlebih dahulu sebelum membuka pratinjau Bilik Suara.');
            }
            if ($election->candidates->isEmpty()) {
                return redirect()->route('panitia.paslon.index')
                    ->with('info', 'Tambahkan minimal 1 pasangan calon terlebih dahulu sebelum melihat pratinjau Bilik Suara.');
            }
        }

        $candidates = $election ? $election->candidates : collect();
        $isPreviewMode = ($votingRole !== 'voter');
        $activeTokenCode = $request->session()->get('active_token_code');
        $voterName = $request->session()->get('voter_name');
        $voterKelas = $request->session()->get('voter_kelas');

        return view('landing.bilik-suara', compact(
            'election',
            'candidates',
            'isPreviewMode',
            'activeTokenCode',
            'voterName',
            'voterKelas'
        ));
    }

    public function submitVote(Request $request)
    {
        $request->validate([
            'candidate_id' => ['required', 'integer', 'exists:candidates,id'],
        ], [
            'candidate_id.required' => 'Pilih satu pasangan calon terlebih dahulu.',
        ]);

        // Jika bukan peserta ber-token 1x pakai -> mode pratinjau (tidak menyimpan suara)
        if ($request->session()->get('voting_role') !== 'voter') {
            $candidate = Candidate::find($request->input('candidate_id'));
            return redirect()->route('bilik-suara')
                ->with('preview_success', 'Pratinjau selesai! Kamu baru saja mencoba memilih Paslon #' . ($candidate->number ?? '-') . ' (' . ($candidate->chairman_name ?? '') . ' & ' . ($candidate->vice_name ?? '') . '). Karena ini mode pratinjau panitia, suara tidak disimpan.');
        }

        $tokenId = $request->session()->get('voter_token_id');
        $candidateId = (int) $request->input('candidate_id');

        try {
            $chosenCandidate = DB::transaction(function () use ($tokenId, $candidateId) {
                $voterToken = VoterToken::where('id', $tokenId)->lockForUpdate()->first();

                if (!$voterToken || $voterToken->is_used) {
                    throw new \RuntimeException('Token ini sudah digunakan untuk memilih (1x pakai).');
                }

                $candidate = Candidate::where('id', $candidateId)
                    ->where('election_id', $voterToken->election_id)
                    ->first();

                if (!$candidate) {
                    throw new \RuntimeException('Pasangan calon tidak valid untuk pemilihan ini.');
                }

                Vote::create([
                    'election_id' => $voterToken->election_id,
                    'voter_token_id' => $voterToken->id,
                    'candidate_id' => $candidate->id,
                    'voted_at' => now(),
                ]);

                $voterToken->update([
                    'is_used' => true,
                    'used_at' => now(),
                ]);

                return $candidate;
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('voter.gate')->with('error', $e->getMessage());
        }

        $tokenCode = $request->session()->get('active_token_code');

        // Kunci & akhiri sesi token peserta agar tidak bisa memilih lagi
        $request->session()->forget([
            'voting_role',
            'voter_token_id',
            'election_id',
            'active_token_code',
            'voter_name',
            'voter_kelas',
        ]);

        return redirect()->route('hasil')->with([
            'just_voted' => true,
            'voted_token' => $tokenCode,
            'voted_paslon_number' => $chosenCandidate->number,
        ]);
    }

    public function hasil(Request $request)
    {
        $canViewLive = Auth::check() && Auth::user()->canViewLiveResults();
        $election = $this->resolveElection($request);

        $results = collect();
        $totalVotes = 0;
        $totalTokens = 0;
        $usedTokens = 0;
        $participationRate = 0;

        if ($canViewLive && $election) {
            $candidates = Candidate::where('election_id', $election->id)
                ->withCount('votes')
                ->orderBy('number')
                ->get();

            $totalVotes = $candidates->sum('votes_count');
            $totalTokens = VoterToken::where('election_id', $election->id)->count();
            $usedTokens = VoterToken::where('election_id', $election->id)->where('is_used', true)->count();
            $participationRate = $totalTokens > 0 ? round(($usedTokens / $totalTokens) * 100, 1) : 0;

            $results = $candidates->map(function ($c) use ($totalVotes) {
                $c->percentage = $totalVotes > 0 ? round(($c->votes_count / $totalVotes) * 100, 1) : 0;
                return $c;
            })->sortByDesc('votes_count')->values();
        }

        $nextUpgradePackage = ($canViewLive && $election && $election->package)
            ? Package::where('is_active', true)
                ->where('price', '>', $election->package->price)
                ->orderBy('price', 'asc')
                ->first()
            : null;

        return view('landing.hasil', compact(
            'nextUpgradePackage',
            'canViewLive',
            'election',
            'results',
            'totalVotes',
            'totalTokens',
            'usedTokens',
            'participationRate'
        ));
    }
}
