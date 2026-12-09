<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\VoterToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminTokenController extends Controller
{
    private function resolveTargetElection(Request $request): ?Election
    {
        $user = Auth::user();
        if ($user->isSuperAdmin()) {
            $id = $request->input('election_id', $request->query('election_id'));
            if ($id) {
                return Election::with('package')->find($id);
            }
            return Election::with('package')->where('is_active', true)->latest('id')->first();
        }

        return $user->activeElection();
    }

    private function generateUniqueTokenCode(string $prefix): string
    {
        $cleanPrefix = strtoupper(preg_replace('/[^A-Za-z0-9\-]/', '', $prefix ?: 'OSIS-'));
        if (!str_ends_with($cleanPrefix, '-')) {
            $cleanPrefix .= '-';
        }

        do {
            $code = $cleanPrefix . strtoupper(Str::random(5));
        } while (VoterToken::where('token', $code)->exists());

        return $code;
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $elections = $user->isSuperAdmin() ? Election::with('package')->latest('id')->get() : collect();
        $election = $this->resolveTargetElection($request);

        $tokens = $election
            ? VoterToken::where('election_id', $election->id)->orderBy('is_used')->orderBy('id')->get()
            : collect();

        $maxVoters = $election?->package?->max_voters ?? 10;
        $remainingSlots = $election ? $election->remainingVoterSlots() : 0;
        $quotaReached = $remainingSlots <= 0;

        return view('admin.tokens', compact(
            'election',
            'elections',
            'tokens',
            'maxVoters',
            'remainingSlots',
            'quotaReached'
        ));
    }

    public function storeSingle(Request $request)
    {
        $election = $this->resolveTargetElection($request);
        if (!$election) {
            return back()->with('error', 'Anda belum memiliki pemilihan aktif.');
        }

        if (!$election->canAddVoterToken()) {
            $pkgName = $election->package->name ?? 'Paket Aktif';
            $max = $election->package->max_voters ?? 10;
            return back()->with('error', "Batas {$pkgName} tercapai (maksimal {$max} Token Pemilih). Upgrade ke Paket B untuk kapasitas hingga 20 Pemilih.");
        }

        $data = $request->validate([
            'student_name' => ['nullable', 'string', 'max:120'],
            'kelas' => ['nullable', 'string', 'max:50'],
            'custom_token' => ['nullable', 'string', 'max:40'],
        ]);

        if (!empty($data['custom_token'])) {
            $code = strtoupper(trim($data['custom_token']));
            if (VoterToken::where('token', $code)->exists()) {
                return back()->with('error', "Kode token {$code} sudah ada. Gunakan kode lain atau biarkan kosong untuk dibuat otomatis.");
            }
        } else {
            $code = $this->generateUniqueTokenCode('OSIS-');
        }

        VoterToken::create([
            'election_id' => $election->id,
            'token' => $code,
            'student_name' => $data['student_name'] ?: 'Peserta Pemilih',
            'kelas' => $data['kelas'] ?: '-',
            'is_used' => false,
        ]);

        return back()->with('success', "Token peserta {$code} berhasil dibuat (berlaku 1x pakai).");
    }

    public function generateBatch(Request $request)
    {
        $election = $this->resolveTargetElection($request);
        if (!$election) {
            return back()->with('error', 'Anda belum memiliki pemilihan aktif.');
        }

        $remaining = $election->remainingVoterSlots();
        if ($remaining <= 0) {
            $pkgName = $election->package->name ?? 'Paket Aktif';
            $max = $election->package->max_voters ?? 10;
            return back()->with('error', "Batas {$pkgName} tercapai ({$max}/{$max} Token). Upgrade ke Paket B untuk menambah kuota pemilih.");
        }

        $data = $request->validate([
            'count' => ['required', 'integer', 'min:1', 'max:50'],
            'prefix' => ['nullable', 'string', 'max:15'],
            'kelas_default' => ['nullable', 'string', 'max:50'],
        ]);

        $toCreate = min((int) $data['count'], $remaining);
        $prefix = $data['prefix'] ?: 'OSIS-';
        $kelas = $data['kelas_default'] ?: 'Siswa';

        for ($i = 1; $i <= $toCreate; $i++) {
            $code = $this->generateUniqueTokenCode($prefix);
            VoterToken::create([
                'election_id' => $election->id,
                'token' => $code,
                'student_name' => 'Peserta ' . $code,
                'kelas' => $kelas,
                'is_used' => false,
            ]);
        }

        $note = $toCreate < (int) $data['count']
            ? " (dibatasi sisa kuota paket: {$toCreate} token)"
            : '';

        return back()->with('success', "{$toCreate} token peserta 1x pakai berhasil di-generate{$note}!");
    }

    public function regeneratePanitiaToken(Request $request)
    {
        $election = $this->resolveTargetElection($request);
        if (!$election) {
            return back()->with('error', 'Pemilihan aktif tidak ditemukan.');
        }

        do {
            $newToken = 'PANITIA-' . strtoupper(Str::random(6));
        } while (Election::where('panitia_token', $newToken)->exists());

        $election->update(['panitia_token' => $newToken]);

        return back()->with('success', "Token Panitia berhasil diperbarui menjadi: {$newToken} (berkali-kali pakai).");
    }

    public function destroy(VoterToken $voterToken)
    {
        $user = Auth::user();
        if (!$user->isSuperAdmin() && $voterToken->election->user_id !== $user->id) {
            abort(403);
        }

        if ($voterToken->is_used) {
            return back()->with('error', "Token {$voterToken->token} sudah digunakan memilih dan tidak boleh dihapus demi integritas data suara.");
        }

        $code = $voterToken->token;
        $voterToken->delete();

        return back()->with('success', "Token {$code} berhasil dihapus. Kuota pemilih bertambah 1 slot.");
    }

    public function exportCsv(Request $request)
    {
        $election = $this->resolveTargetElection($request);
        if (!$election) {
            return back()->with('error', 'Pemilihan aktif tidak ditemukan.');
        }

        $tokens = VoterToken::where('election_id', $election->id)->orderBy('id')->get();
        $filename = 'token-peserta-' . Str::slug($election->school_name) . '.csv';

        return response()->streamDownload(function () use ($tokens, $election) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Sekolah', 'Kode Token (1x Pakai)', 'Nama Siswa', 'Kelas', 'Status', 'Waktu Memilih']);
            foreach ($tokens as $t) {
                fputcsv($out, [
                    $election->school_name,
                    $t->token,
                    $t->student_name,
                    $t->kelas,
                    $t->is_used ? 'Sudah Memilih' : 'Belum Dipakai',
                    $t->used_at ? $t->used_at->format('Y-m-d H:i:s') : '-',
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
