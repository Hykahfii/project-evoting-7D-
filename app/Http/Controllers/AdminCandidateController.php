<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Election;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminCandidateController extends Controller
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

    public function index(Request $request)
    {
        $user = Auth::user();
        $elections = $user->isSuperAdmin() ? Election::with('package')->latest('id')->get() : collect();
        $election = $this->resolveTargetElection($request);

        $candidates = $election
            ? Candidate::where('election_id', $election->id)->withCount('votes')->orderBy('number')->get()
            : collect();

        $maxCandidates = $election?->package?->max_candidates ?? 4;
        $quotaReached = $election ? ($candidates->count() >= $maxCandidates) : true;
        $presetPhotos = [
            'paslon1.jpg', 'paslon2.jpg', 'paslon3.jpg', 'paslon4.jpg',
            'paslon5.jpg', 'paslon6.jpg', 'paslon7.jpg', 'paslon8.jpg',
        ];

        return view('admin.paslon', compact(
            'election',
            'elections',
            'candidates',
            'maxCandidates',
            'quotaReached',
            'presetPhotos'
        ));
    }

    public function store(Request $request)
    {
        $election = $this->resolveTargetElection($request);
        if (!$election) {
            return back()->with('error', 'Anda belum memiliki pemilihan aktif. Silakan pilih paket dan selesaikan pembayaran QRIS terlebih dahulu.');
        }

        // Strict Quota Enforcement
        if (!$election->canAddCandidate()) {
            $pkgName = $election->package->name ?? 'Paket Aktif';
            $max = $election->package->max_candidates ?? 4;
            return back()->with('error', "Batas {$pkgName} tercapai (maksimal {$max} Paslon). Upgrade ke Paket B untuk menambah hingga 6 Paslon.");
        }

        $data = $request->validate([
            'number' => ['required', 'string', 'max:10'],
            'chairman_name' => ['required', 'string', 'max:120'],
            'chairman_class' => ['required', 'string', 'max:50'],
            'chairman_photo_preset' => ['nullable', 'string', 'max:100'],
            'chairman_photo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'vice_name' => ['required', 'string', 'max:120'],
            'vice_class' => ['required', 'string', 'max:50'],
            'vice_photo_preset' => ['nullable', 'string', 'max:100'],
            'vice_photo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'motto' => ['nullable', 'string', 'max:255'],
            'vision' => ['nullable', 'string'],
            'mission_text' => ['nullable', 'string'],
            'program_kerja_text' => ['nullable', 'string'],
            'chairman_experience_text' => ['nullable', 'string'],
            'vice_experience_text' => ['nullable', 'string'],
        ]);

        $number = str_pad(trim($data['number']), 2, '0', STR_PAD_LEFT);
        if (Candidate::where('election_id', $election->id)->where('number', $number)->exists()) {
            return back()->with('error', "Nomor urut Paslon {$number} sudah digunakan pada pemilihan ini.")->withInput();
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

        return back()->with('success', "Paslon #{$number} ({$data['chairman_name']} & {$data['vice_name']}) berhasil ditambahkan!");
    }

    public function update(Request $request, Candidate $candidate)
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
            'chairman_photo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'vice_name' => ['required', 'string', 'max:120'],
            'vice_class' => ['required', 'string', 'max:50'],
            'vice_photo_preset' => ['nullable', 'string', 'max:100'],
            'vice_photo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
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
            return back()->with('error', "Nomor urut Paslon {$number} sudah dipakai paslon lain.");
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

        return back()->with('success', "Data Paslon #{$number} berhasil diperbarui.");
    }

    public function destroy(Candidate $candidate)
    {
        $user = Auth::user();
        if (!$user->isSuperAdmin() && $candidate->election->user_id !== $user->id) {
            abort(403);
        }

        $label = "Paslon #{$candidate->number} ({$candidate->chairman_name} & {$candidate->vice_name})";
        $candidate->delete();

        return back()->with('success', "{$label} berhasil dihapus.");
    }
}
