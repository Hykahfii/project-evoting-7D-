<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Election;
use App\Models\Package;
use App\Models\VoterToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PanitiaWorkspaceController extends Controller
{
    private function resolveElection(Request $request): ?Election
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

    private function parseLines(?string $text): array
    {
        if (!$text) {
            return [];
        }

        return array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $text)),
            fn ($line) => $line !== ''
        ));
    }

    private function handlePhotoUpload(Request $request, string $field, string $fallback): string
    {
        if ($request->hasFile($field) && $request->file($field)->isValid()) {
            $file = $request->file($field);
            $dir = public_path('landing/img/uploads');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = 'paslon_' . time() . '_' . Str::random(6) . '.' . $ext;
            $file->move($dir, $filename);
            return 'uploads/' . $filename;
        }

        return $fallback;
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

    private function redirectToTab(string $tab, ?Election $election = null)
    {
        $params = ['tab' => $tab];
        if (Auth::user()->isSuperAdmin() && $election) {
            $params['election_id'] = $election->id;
        }
        return redirect()->route('panitia.paslon.index', $params);
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();
        $elections = $isSuperAdmin ? Election::with('package')->latest('id')->get() : collect();
        $election = $this->resolveElection($request);
        $packages = Package::where('is_active', true)->orderBy('id', 'asc')->get();
        $nextUpgradePackage = ($election && $election->package)
            ? Package::where('is_active', true)
                ->where('price', '>', $election->package->price)
                ->orderBy('price', 'asc')
                ->first()
            : null;

        $activeTab = in_array($request->query('tab'), ['paslon', 'token'], true)
            ? $request->query('tab')
            : (session('active_tab', 'paslon'));

        $candidates = collect();
        $tokens = collect();
        $maxCandidates = 4;
        $maxVoters = 10;
        $remainingCandidates = 0;
        $remainingVoters = 0;
        $candidateQuotaReached = true;
        $voterQuotaReached = true;
        $usedTokensCount = 0;
        $totalVotes = 0;

        if ($election) {
            $candidates = Candidate::where('election_id', $election->id)
                ->withCount('votes')
                ->orderBy('number')
                ->get();

            $tokens = VoterToken::where('election_id', $election->id)
                ->orderBy('is_used')
                ->orderBy('id')
                ->get();

            $maxCandidates = $election->package->max_candidates ?? 4;
            $maxVoters = $election->package->max_voters ?? 10;
            $remainingCandidates = max(0, $maxCandidates - $candidates->count());
            $remainingVoters = max(0, $maxVoters - $tokens->count());
            $candidateQuotaReached = $remainingCandidates <= 0;
            $voterQuotaReached = $remainingVoters <= 0;
            $usedTokensCount = $tokens->where('is_used', true)->count();
            $totalVotes = $candidates->sum('votes_count');
        }

        $presetPhotos = [
            'paslon1.jpg', 'paslon2.jpg', 'paslon3.jpg', 'paslon4.jpg',
            'paslon5.jpg', 'paslon6.jpg', 'paslon7.jpg', 'paslon8.jpg',
        ];

        $nextNumber = str_pad($candidates->count() + 1, 2, '0', STR_PAD_LEFT);
        if ($election) {
            $n = 1;
            while ($candidates->contains('number', str_pad((string) $n, 2, '0', STR_PAD_LEFT))) {
                $n++;
            }
            $nextNumber = str_pad((string) $n, 2, '0', STR_PAD_LEFT);
        }

        return view('landing.kelola-paslon', compact(
            'isSuperAdmin',
            'elections',
            'election',
            'packages',
            'nextUpgradePackage',
            'activeTab',
            'candidates',
            'tokens',
            'maxCandidates',
            'maxVoters',
            'remainingCandidates',
            'remainingVoters',
            'candidateQuotaReached',
            'voterQuotaReached',
            'usedTokensCount',
            'totalVotes',
            'presetPhotos',
            'nextNumber'
        ));
    }

    // =========================================================
    // TAB 1: CRUD PASANGAN CALON (PASLON)
    // =========================================================

    public function storeCandidate(Request $request)
    {
        $election = $this->resolveElection($request);
        if (!$election) {
            return redirect()->route('panitia.paslon.index')
                ->with('error', 'Anda belum memiliki paket aktif. Pilih Paket A atau Paket B dan selesaikan pembayaran QRIS terlebih dahulu.');
        }

        if (!$election->canAddCandidate()) {
            $pkgName = $election->package->name ?? 'Paket Aktif';
            $max = $election->package->max_candidates ?? 4;
            return $this->redirectToTab('paslon', $election)
                ->with('error', "Batas {$pkgName} tercapai (maksimal {$max} Paslon). Upgrade ke paket yang lebih tinggi untuk menambah hingga 6 Paslon.");
        }

        $data = $request->validate([
            'number' => ['required', 'string', 'max:10'],
            'chairman_name' => ['required', 'string', 'max:120'],
            'chairman_class' => ['required', 'string', 'max:50'],
            'chairman_photo_preset' => ['nullable', 'string', 'max:100'],
            'chairman_photo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'vice_name' => ['required', 'string', 'max:120'],
            'vice_class' => ['required', 'string', 'max:50'],
            'vice_photo_preset' => ['nullable', 'string', 'max:100'],
            'vice_photo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'motto' => ['nullable', 'string', 'max:255'],
            'vision' => ['nullable', 'string'],
            'mission_text' => ['nullable', 'string'],
            'program_kerja_text' => ['nullable', 'string'],
            'chairman_experience_text' => ['nullable', 'string'],
            'vice_experience_text' => ['nullable', 'string'],
        ], [
            'number.required' => 'Nomor urut paslon wajib diisi.',
            'chairman_name.required' => 'Nama calon ketua wajib diisi.',
            'chairman_class.required' => 'Kelas calon ketua wajib diisi.',
            'vice_name.required' => 'Nama calon wakil ketua wajib diisi.',
            'vice_class.required' => 'Kelas calon wakil ketua wajib diisi.',
            'chairman_photo_file.image' => 'Foto calon ketua harus berupa file gambar (JPG/PNG/WEBP).',
            'chairman_photo_file.max' => 'Ukuran foto calon ketua maksimal 10 MB.',
            'vice_photo_file.image' => 'Foto calon wakil harus berupa file gambar (JPG/PNG/WEBP).',
            'vice_photo_file.max' => 'Ukuran foto calon wakil maksimal 10 MB.',
        ]);

        $number = str_pad(trim($data['number']), 2, '0', STR_PAD_LEFT);
        if (Candidate::where('election_id', $election->id)->where('number', $number)->exists()) {
            return $this->redirectToTab('paslon', $election)
                ->with('error', "Nomor urut Paslon {$number} sudah dipakai. Gunakan nomor lain.")
                ->withInput();
        }

        $chairPhoto = $this->handlePhotoUpload($request, 'chairman_photo_file', $data['chairman_photo_preset'] ?: 'paslon1.jpg');
        $vicePhoto = $this->handlePhotoUpload($request, 'vice_photo_file', $data['vice_photo_preset'] ?: 'paslon5.jpg');

        Candidate::create([
            'election_id' => $election->id,
            'number' => $number,
            'chairman_name' => $data['chairman_name'],
            'chairman_class' => $data['chairman_class'],
            'chairman_photo' => $chairPhoto,
            'vice_name' => $data['vice_name'],
            'vice_class' => $data['vice_class'],
            'vice_photo' => $vicePhoto,
            'motto' => $data['motto'] ?? null,
            'vision' => $data['vision'] ?? null,
            'mission' => $this->parseLines($data['mission_text'] ?? null),
            'program_kerja' => $this->parseLines($data['program_kerja_text'] ?? null),
            'chairman_experience' => $this->parseLines($data['chairman_experience_text'] ?? null),
            'vice_experience' => $this->parseLines($data['vice_experience_text'] ?? null),
        ]);

        return $this->redirectToTab('paslon', $election)
            ->with('success', "Paslon #{$number} ({$data['chairman_name']} & {$data['vice_name']}) berhasil disimpan!");
    }

    public function updateCandidate(Request $request, Candidate $candidate)
    {
        $user = Auth::user();
        if (!$user->isSuperAdmin() && $candidate->election->user_id !== $user->id) {
            abort(403);
        }

        $data = $request->validate([
            'number' => ['required', 'string', 'max:10'],
            'chairman_name' => ['required', 'string', 'max:120'],
            'chairman_class' => ['required', 'string', 'max:50'],
            'chairman_photo_preset' => ['nullable', 'string', 'max:100'],
            'chairman_photo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'vice_name' => ['required', 'string', 'max:120'],
            'vice_class' => ['required', 'string', 'max:50'],
            'vice_photo_preset' => ['nullable', 'string', 'max:100'],
            'vice_photo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'motto' => ['nullable', 'string', 'max:255'],
            'vision' => ['nullable', 'string'],
            'mission_text' => ['nullable', 'string'],
            'program_kerja_text' => ['nullable', 'string'],
            'chairman_experience_text' => ['nullable', 'string'],
            'vice_experience_text' => ['nullable', 'string'],
        ]);

        $number = str_pad(trim($data['number']), 2, '0', STR_PAD_LEFT);
        $duplicate = Candidate::where('election_id', $candidate->election_id)
            ->where('number', $number)
            ->where('id', '!=', $candidate->id)
            ->exists();

        if ($duplicate) {
            return $this->redirectToTab('paslon', $candidate->election)
                ->with('error', "Nomor urut Paslon {$number} sudah dipakai paslon lain.");
        }

        $chairPhoto = $this->handlePhotoUpload(
            $request,
            'chairman_photo_file',
            $data['chairman_photo_preset'] ?: $candidate->chairman_photo
        );
        $vicePhoto = $this->handlePhotoUpload(
            $request,
            'vice_photo_file',
            $data['vice_photo_preset'] ?: $candidate->vice_photo
        );

        $candidate->update([
            'number' => $number,
            'chairman_name' => $data['chairman_name'],
            'chairman_class' => $data['chairman_class'],
            'chairman_photo' => $chairPhoto,
            'vice_name' => $data['vice_name'],
            'vice_class' => $data['vice_class'],
            'vice_photo' => $vicePhoto,
            'motto' => $data['motto'] ?? null,
            'vision' => $data['vision'] ?? null,
            'mission' => $this->parseLines($data['mission_text'] ?? null),
            'program_kerja' => $this->parseLines($data['program_kerja_text'] ?? null),
            'chairman_experience' => $this->parseLines($data['chairman_experience_text'] ?? null),
            'vice_experience' => $this->parseLines($data['vice_experience_text'] ?? null),
        ]);

        return $this->redirectToTab('paslon', $candidate->election)
            ->with('success', "Data Paslon #{$number} berhasil diperbarui.");
    }

    public function destroyCandidate(Candidate $candidate)
    {
        $user = Auth::user();
        if (!$user->isSuperAdmin() && $candidate->election->user_id !== $user->id) {
            abort(403);
        }

        $election = $candidate->election;
        $label = "Paslon #{$candidate->number} ({$candidate->chairman_name} & {$candidate->vice_name})";
        $candidate->delete();

        return $this->redirectToTab('paslon', $election)
            ->with('success', "{$label} berhasil dihapus. Kuota paslon bertambah 1 slot.");
    }

    // =========================================================
    // TAB 2: KELOLA TOKEN PESERTA (1x PAKAI) & TOKEN PANITIA
    // =========================================================

    public function storeSingleToken(Request $request)
    {
        $election = $this->resolveElection($request);
        if (!$election) {
            return redirect()->route('panitia.paslon.index', ['tab' => 'token'])
                ->with('error', 'Anda belum memiliki paket aktif.');
        }

        if (!$election->canAddVoterToken()) {
            $pkgName = $election->package->name ?? 'Paket Aktif';
            $max = $election->package->max_voters ?? 10;
            return $this->redirectToTab('token', $election)
                ->with('error', "Batas {$pkgName} tercapai (maksimal {$max} Token Pemilih). Upgrade ke paket yang lebih tinggi untuk kapasitas hingga 20 Pemilih.");
        }

        $data = $request->validate([
            'student_name' => ['nullable', 'string', 'max:120'],
            'kelas' => ['nullable', 'string', 'max:50'],
            'custom_token' => ['nullable', 'string', 'max:40'],
        ]);

        if (!empty($data['custom_token'])) {
            $code = strtoupper(trim($data['custom_token']));
            if (VoterToken::where('token', $code)->exists()) {
                return $this->redirectToTab('token', $election)
                    ->with('error', "Kode token {$code} sudah terdaftar. Pakai kode lain atau kosongkan untuk dibuat otomatis.")
                    ->withInput();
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

        return $this->redirectToTab('token', $election)
            ->with('success', "Token peserta {$code} berhasil dibuat (berlaku 1x pakai).");
    }

    public function generateBatchTokens(Request $request)
    {
        $election = $this->resolveElection($request);
        if (!$election) {
            return redirect()->route('panitia.paslon.index', ['tab' => 'token'])
                ->with('error', 'Anda belum memiliki paket aktif.');
        }

        $remaining = $election->remainingVoterSlots();
        if ($remaining <= 0) {
            $pkgName = $election->package->name ?? 'Paket Aktif';
            $max = $election->package->max_voters ?? 10;
            return $this->redirectToTab('token', $election)
                ->with('error', "Batas {$pkgName} tercapai ({$max}/{$max} Token). Upgrade ke paket yang lebih tinggi untuk menambah kuota pemilih.");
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

        return $this->redirectToTab('token', $election)
            ->with('success', "{$toCreate} token peserta 1x pakai berhasil dibuat{$note}!");
    }

    public function regeneratePanitiaToken(Request $request)
    {
        $election = $this->resolveElection($request);
        if (!$election) {
            return redirect()->route('panitia.paslon.index', ['tab' => 'token'])
                ->with('error', 'Pemilihan aktif tidak ditemukan.');
        }

        do {
            $newToken = 'PANITIA-' . strtoupper(Str::random(6));
        } while (Election::where('panitia_token', $newToken)->exists());

        $election->update(['panitia_token' => $newToken]);

        return $this->redirectToTab('token', $election)
            ->with('success', "Token Panitia diperbarui menjadi: {$newToken} (berkali-kali pakai).");
    }

    public function destroyToken(VoterToken $voterToken)
    {
        $user = Auth::user();
        if (!$user->isSuperAdmin() && $voterToken->election->user_id !== $user->id) {
            abort(403);
        }

        $election = $voterToken->election;
        if ($voterToken->is_used) {
            return $this->redirectToTab('token', $election)
                ->with('error', "Token {$voterToken->token} sudah digunakan memilih dan terkunci demi integritas suara.");
        }

        $code = $voterToken->token;
        $voterToken->delete();

        return $this->redirectToTab('token', $election)
            ->with('success', "Token {$code} berhasil dihapus. Kuota pemilih bertambah 1 slot.");
    }

    public function exportTokensCsv(Request $request)
    {
        $election = $this->resolveElection($request);
        if (!$election) {
            return redirect()->route('panitia.paslon.index', ['tab' => 'token'])
                ->with('error', 'Pemilihan aktif tidak ditemukan.');
        }

        $tokens = VoterToken::where('election_id', $election->id)->orderBy('id')->get();
        $filename = 'token-peserta-' . Str::slug($election->school_name) . '.csv';

        return response()->streamDownload(function () use ($tokens, $election) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM agar rapi saat dibuka di Microsoft Excel / Numbers macOS
            fwrite($out, "\xEF\xBB\xBF");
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
