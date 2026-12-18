<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class AdminPackageController extends Controller
{
    // =====================================
    // CEK AKSES SUPER ADMIN
    // =====================================

    private function authorizeSuperAdmin(): void
    {
        if (!auth()->check() || !auth()->user()->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin yang dapat mengelola paket.');
        }
    }


    // =====================================
    // MEMBUAT SLUG UNIK
    // =====================================

    private function generateUniqueSlug(
        string $value,
        ?int $ignoreId = null
    ): string {
        $originalSlug = Str::slug($value);

        if ($originalSlug === '') {
            $originalSlug = 'paket';
        }

        $slug = $originalSlug;
        $counter = 1;

        while (
            Package::where('slug', $slug)
                ->when($ignoreId, function ($query) use ($ignoreId) {
                    $query->where('id', '!=', $ignoreId);
                })
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }


    // =====================================
    // DAFTAR PAKET
    // =====================================

    public function index()
    {
        $this->authorizeSuperAdmin();

        $packages = Package::withCount([
            'transactions',
            'elections',
        ])
            ->orderBy('price')
            ->orderBy('id')
            ->get();

        return view('admin.paket.index', compact('packages'));
    }


    // =====================================
    // FORM TAMBAH PAKET
    // =====================================

    public function create()
    {
        $this->authorizeSuperAdmin();

        return view('admin.paket.create');
    }


    // =====================================
    // SIMPAN PAKET BARU
    // =====================================

    public function store(Request $request)
    {
        $this->authorizeSuperAdmin();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'max_voters' => ['required', 'integer', 'min:1'],
            'max_candidates' => ['required', 'integer', 'min:1'],
            'features' => ['nullable', 'array'],
            'features.*' => ['nullable', 'string', 'max:255'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        // Slug otomatis dan unik
        $data['slug'] = $this->generateUniqueSlug(
            $request->input('slug') ?: $data['name']
        );

        // Bersihkan fasilitas kosong
        $data['features'] = array_values(array_filter(
            $data['features'] ?? [],
            fn ($feature) => trim((string) $feature) !== ''
        ));

        // Status checkbox
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        // Simpan paket dan atur rekomendasi
        DB::transaction(function () use ($data) {

            // Jika paket baru dijadikan rekomendasi,
            // nonaktifkan rekomendasi paket lainnya.
            if ($data['is_featured']) {
                Package::query()->update([
                    'is_featured' => false,
                ]);
            }

            Package::create($data);
        });

        return redirect()
            ->route('admin.paket.index')
            ->with('success', 'Paket baru berhasil ditambahkan.');
    }


    // =====================================
    // FORM EDIT PAKET
    // =====================================

    public function edit(Package $package)
    {
        $this->authorizeSuperAdmin();

        return view('admin.paket.edit', compact('package'));
    }


    // =====================================
    // UPDATE PAKET
    // =====================================

    public function update(Request $request, Package $package)
    {
        $this->authorizeSuperAdmin();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'max_voters' => ['required', 'integer', 'min:1'],
            'max_candidates' => ['required', 'integer', 'min:1'],
            'features' => ['nullable', 'array'],
            'features.*' => ['nullable', 'string', 'max:255'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        // Slug unik, kecuali milik paket yang sedang diedit
        $data['slug'] = $this->generateUniqueSlug(
            $request->input('slug') ?: $data['name'],
            $package->id
        );

        // Bersihkan fasilitas kosong
        $data['features'] = array_values(array_filter(
            $data['features'] ?? [],
            fn ($feature) => trim((string) $feature) !== ''
        ));

        // Status checkbox
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        // Update paket dan atur rekomendasi
        DB::transaction(function () use ($data, $package) {

            // Jika paket ini dipilih sebagai rekomendasi,
            // hapus status rekomendasi paket lainnya.
            if ($data['is_featured']) {
                Package::where('id', '!=', $package->id)
                    ->update([
                        'is_featured' => false,
                    ]);
            }

            $package->update($data);
        });

        return redirect()
            ->route('admin.paket.index')
            ->with('success', 'Paket berhasil diperbarui.');
    }


    // =====================================
    // AKTIF / NONAKTIF PAKET
    // =====================================

    public function toggleStatus(Package $package)
    {
        $this->authorizeSuperAdmin();

        $package->update([
            'is_active' => !$package->is_active,
        ]);

        return back()->with(
            'success',
            'Status paket berhasil diperbarui.'
        );
    }


    // =====================================
    // HAPUS PAKET
    // =====================================

    public function destroy(Package $package)
    {
        $this->authorizeSuperAdmin();

        // Cegah penghapusan paket yang sudah digunakan
        if (
            $package->transactions()->exists() ||
            $package->elections()->exists()
        ) {
            return back()->with(
                'error',
                'Paket tidak dapat dihapus karena sudah digunakan dalam transaksi atau pemilihan.'
            );
        }

        $package->delete();

        return redirect()
            ->route('admin.paket.index')
            ->with('success', 'Paket berhasil dihapus.');
    }
}
