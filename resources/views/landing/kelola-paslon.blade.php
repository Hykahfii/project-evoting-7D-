@extends('landing.layouts.app')

@section('title', 'Masukkan Paslon & Token — ' . ($election->school_name ?? 'Portal Panitia E-Voting OSIS'))

@push('styles')
<style>
    .ev-ws-hero {
        background: linear-gradient(135deg, #002691 0%, #3a1c71 60%, #ff007a 100%);
        padding: 150px 0 68px;
        color: #fff;
    }
    .ev-ws-hero h1 {
        color: #fff;
        font-weight: 800;
        font-size: clamp(1.85rem, 3.5vw, 2.6rem);
        margin-bottom: 8px;
    }
    .ev-ws-section {
        background: #f5f8fd;
        padding: 46px 0 92px;
        min-height: 60vh;
    }
    .ev-ws-card {
        background: #fff;
        border: 1px solid #e2eaf6;
        border-radius: 18px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(0, 38, 145, 0.055);
        margin-bottom: 24px;
    }
    .ev-ws-progress-track {
        height: 9px;
        background: #eaf0fa;
        border-radius: 999px;
        overflow: hidden;
    }
    .ev-ws-progress-bar {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #002691, #3867d6);
        transition: width .25s ease;
    }
    .ev-ws-progress-bar--full {
        background: linear-gradient(90deg, #e0006b, #ff007a);
    }
    .ev-ws-progress-bar--green {
        background: linear-gradient(90deg, #157347, #20c997);
    }
    .ev-ws-tabs {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 8px;
        background: #ffffff;
        border: 1px solid #dce6f8;
        padding: 7px;
        border-radius: 14px;
        margin-bottom: 26px;
        box-shadow: 0 6px 18px rgba(0, 38, 145, 0.05);
    }
    .ev-ws-tab {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 12px 22px;
        border-radius: 10px;
        border: 0;
        background: transparent;
        color: #4f627e;
        font-weight: 700;
        font-size: 14.5px;
        cursor: pointer;
        text-decoration: none !important;
        transition: background .2s ease, color .2s ease;
    }
    .ev-ws-tab:hover {
        color: #002691;
        background: #f2f6ff;
    }
    .ev-ws-tab.is-active {
        background: #002691;
        color: #fff;
        box-shadow: 0 6px 14px rgba(0, 38, 145, 0.22);
    }
    .ev-ws-tab-pill {
        font-size: 12px;
        font-weight: 800;
        padding: 2px 9px;
        border-radius: 999px;
        background: rgba(0, 38, 145, 0.1);
        color: #002691;
    }
    .ev-ws-tab.is-active .ev-ws-tab-pill {
        background: #ff007a;
        color: #fff;
    }
    .ev-ws-panel[hidden] {
        display: none !important;
    }
    .ev-ws-form-box {
        background: #fbfdff;
        border: 1.5px solid #d7e3f7;
        border-radius: 16px;
        padding: 26px;
        margin-bottom: 28px;
    }
    .ev-ws-form-box label {
        font-size: 13px;
        font-weight: 700;
        color: #142f55;
        margin-bottom: 5px;
    }
    .ev-ws-form-box .form-control {
        border-radius: 10px;
        border: 1px solid #cfdced;
        font-size: 14px;
    }
    .ev-ws-form-box .form-control:focus {
        border-color: #ff007a;
        box-shadow: 0 0 0 3px rgba(255, 0, 122, 0.12);
    }
    .ev-ws-paslon-card {
        background: #fff;
        border: 1px solid #e2eaf6;
        border-radius: 16px;
        padding: 24px;
        height: 100%;
        box-shadow: 0 8px 24px rgba(0, 38, 145, 0.05);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .ev-ws-avatar {
        width: 86px;
        height: 86px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #eef2fa;
        box-shadow: 0 4px 12px rgba(0, 38, 145, 0.12);
        margin-bottom: 10px;
    }
    .ev-ws-edit-details {
        margin-top: 14px;
        border-top: 1px solid #edf2f9;
        padding-top: 14px;
    }
    .ev-ws-edit-details > summary {
        list-style: none;
        cursor: pointer;
    }
    .ev-ws-edit-details [hidden] {
        display: none !important;
    }
    .ev-ws-btn-sm {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 15px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        border: 1px solid transparent;
        cursor: pointer;
        text-decoration: none !important;
        transition: opacity .15s ease, background .15s ease;
    }
    .ev-ws-btn-primary {
        background: #ff007a;
        color: #fff !important;
    }
    .ev-ws-btn-navy {
        background: #002691;
        color: #fff !important;
    }
    .ev-ws-btn-soft {
        background: #eef3fc;
        color: #002691 !important;
        border-color: #d7e3f7;
    }
    .ev-ws-btn-danger-soft {
        background: #fff0f4;
        color: #c9184a !important;
        border-color: #f8c6d4;
    }
    .ev-ws-btn-green-soft {
        background: #eaf7f0;
        color: #146c43 !important;
        border-color: #bfe6d1;
    }
    .ev-ws-btn-sm:hover {
        opacity: .9;
    }
    .ev-ws-panitia-token {
        background: linear-gradient(135deg, #002691 0%, #2b1d69 100%);
        color: #fff;
        border-radius: 16px;
        padding: 24px 26px;
        height: 100%;
    }
    .ev-ws-token-display {
        background: rgba(255, 255, 255, 0.14);
        border: 1px dashed rgba(255, 255, 255, 0.45);
        border-radius: 12px;
        padding: 14px 16px;
        text-align: center;
        margin: 16px 0;
    }
    .ev-ws-token-display code {
        color: #fff;
        font-size: 22px;
        font-weight: 800;
        letter-spacing: .12em;
    }
    .ev-ws-filter-btn {
        border: 1px solid #d7e3f7;
        background: #fff;
        color: #4f627e;
        font-size: 12.5px;
        font-weight: 700;
        padding: 6px 13px;
        border-radius: 999px;
        cursor: pointer;
    }
    .ev-ws-filter-btn.is-active {
        background: #002691;
        color: #fff;
        border-color: #002691;
    }
    .ev-ws-upgrade-strip {
        background: #fff4f9;
        border: 1px solid #ffc9e2;
        border-radius: 12px;
        padding: 14px 18px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
</style>
@endpush

@section('content')
<section class="ev-ws-hero">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end" style="gap:16px;">
            <div>
                <span style="display:inline-block; background:rgba(255,255,255,0.18); padding:6px 14px; border-radius:999px; font-size:12px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; margin-bottom:10px;">
                    Portal Panitia &bull; {{ $election->school_name ?? auth()->user()->school_name ?? 'Akun Panitia' }}
                </span>
                <h1>Kelola Paslon &amp; Token Peserta</h1>
                <p style="color:rgba(255,255,255,0.88); margin-bottom:0; max-width:650px;">
                    @if ($election)
                        {{ $election->title }} (Periode {{ $election->period }}) — tambahkan pasangan calon dan bagikan token 1x pakai kepada siswa langsung dari sini.
                    @else
                        Aktifkan salah satu paket langganan melalui pembayaran QRIS (dan verifikasi Super Admin) untuk membuka ruang pemilihan sekolahmu.
                    @endif
                </p>
            </div>

            <div class="d-flex flex-wrap" style="gap:10px;">
                @if ($election)
                    <a href="{{ route('panitia.jadwal.index') }}" class="btn" style="background:rgba(255,255,255,0.18); border:1px solid rgba(255,255,255,0.45); padding:12px 20px;">
                        <i class="fas fa-calendar-alt mr-1"></i> Edit Judul &amp; Jadwal
                    </a>
                @endif
                @if ($isSuperAdmin)
                    <a href="{{ route('AdminDashboard') }}" class="btn" style="background:rgba(255,255,255,0.18); border:1px solid rgba(255,255,255,0.45); padding:12px 20px;">
                        <i class="fas fa-tachometer-alt mr-1"></i> Ke Panel Super Admin
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="ev-ws-section">
    <div class="container">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" style="border-radius:12px;">
                <strong>Berhasil!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif
        @if (session('info'))
            <div class="alert alert-info alert-dismissible fade show mb-4" style="border-radius:12px;">
                {{ session('info') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" style="border-radius:12px;">
                <strong>Perhatian!</strong> {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger mb-4" style="border-radius:12px;">
                <strong>Periksa kembali input Anda:</strong>
                <ul class="mb-0 mt-1 pl-3">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($isSuperAdmin && $elections->count() > 1)
            <div class="ev-ws-card py-3">
                <form method="GET" action="{{ route('panitia.paslon.index') }}" class="d-flex flex-wrap align-items-center" style="gap:10px;">
                    <input type="hidden" name="tab" value="{{ $activeTab }}">
                    <strong style="font-size:14px; color:#002691;">Pilih Sekolah / Pemilihan:</strong>
                    <select name="election_id" class="form-control form-control-sm" style="max-width:340px;" onchange="this.form.submit()">
                        @foreach ($elections as $el)
                            <option value="{{ $el->id }}" {{ ($election && $election->id === $el->id) ? 'selected' : '' }}>
                                {{ $el->school_name }} — {{ $el->package->name ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
        @endif

        @if (!$election)
            <!-- PANITIA BARU BELUM BELI PAKET -->
            <div class="ev-ws-card text-center py-5">
                <div style="display:inline-flex; align-items:center; justify-content:center; width:74px; height:74px; border-radius:50%; background:#fff0f7; color:#ff007a; font-size:30px; margin-bottom:18px;">
                    <i class="fas fa-box-open"></i>
                </div>
                <h3 style="color:#002691; font-weight:800; margin-bottom:10px;">Belum Ada Paket Langganan Aktif</h3>
                <p style="color:#5b6b84; max-width:560px; margin:0 auto 28px;">
                    Akun Panitia kamu sudah siap. Pilih <strong>Paket A</strong> (10 pemilih, 4 paslon) atau <strong>Paket B</strong> (20 pemilih, 6 paslon) dan selesaikan pembayaran <strong>QRIS</strong> untuk mulai mengisi pasangan calon yang masih kosong dan membuat token peserta.
                </p>
                <div class="d-flex justify-content-center flex-wrap" style="gap:12px;">
                    @foreach ($packages as $pkg)
                        <a href="{{ route('paket.show', $pkg->slug) }}"
                           class="btn"
                           style="background:{{ $pkg->is_featured ? '#ff007a' : '#002691' }};">
                            <i class="fas fa-qrcode mr-1"></i> {{ $pkg->name }} ({{ $pkg->formattedPrice() }})
                        </a>
                    @endforeach
                </div>
            </div>
        @else
            @php
                $candPct = min(100, round(($candidates->count() / max(1, $maxCandidates)) * 100));
                $tokenPct = min(100, round(($tokens->count() / max(1, $maxVoters)) * 100));
                $hasUpgrade = isset($nextUpgradePackage) && $nextUpgradePackage !== null;
            @endphp

            <!-- RINGKASAN KUOTA PAKET -->
            <div class="ev-ws-card">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap:12px;">
                    <div>
                        <span style="display:inline-block; background:#eaf0ff; color:#002691; font-size:12px; font-weight:800; padding:4px 12px; border-radius:999px; margin-bottom:6px;">
                            <i class="fas fa-crown mr-1"></i> {{ $election->package->name ?? 'Paket Aktif' }}
                        </span>
                        <h4 style="color:#002691; font-weight:800; margin-bottom:0;">Ringkasan Kuota &amp; Akses Cepat</h4>
                    </div>
                    <div class="d-flex flex-wrap" style="gap:8px;">
                        <a href="{{ route('kandidat') }}" class="ev-ws-btn-sm ev-ws-btn-soft">
                            <i class="fas fa-eye"></i> Lihat Halaman Paslon
                        </a>
                        <a href="{{ route('hasil') }}" class="ev-ws-btn-sm ev-ws-btn-navy">
                            <i class="fas fa-chart-bar"></i> Hasil Real-Time ({{ $totalVotes }})
                        </a>
                        @if ($hasUpgrade)
                            <a href="{{ route('paket.show', $nextUpgradePackage->slug) }}" class="ev-ws-btn-sm ev-ws-btn-primary">
                                <i class="fas fa-arrow-up"></i> Upgrade ke {{ $nextUpgradePackage->name }}
                            </a>
                        @endif
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <div class="d-flex justify-content-between mb-1" style="font-size:13.5px;">
                            <span style="color:#4f627e; font-weight:600;">Kuota Pasangan Calon</span>
                            <strong style="color:#002691;">{{ $candidates->count() }} / {{ $maxCandidates }} Paslon</strong>
                        </div>
                        <div class="ev-ws-progress-track">
                            <div class="ev-ws-progress-bar {{ $candidateQuotaReached ? 'ev-ws-progress-bar--full' : '' }}" style="width: {{ $candPct }}%;"></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between mb-1" style="font-size:13.5px;">
                            <span style="color:#4f627e; font-weight:600;">Kuota Token Peserta (1x Pakai)</span>
                            <strong style="color:#002691;">{{ $tokens->count() }} / {{ $maxVoters }} Pemilih <small class="text-muted">({{ $usedTokensCount }} sudah memilih)</small></strong>
                        </div>
                        <div class="ev-ws-progress-track">
                            <div class="ev-ws-progress-bar {{ $voterQuotaReached ? 'ev-ws-progress-bar--full' : 'ev-ws-progress-bar--green' }}" style="width: {{ $tokenPct }}%;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- NAVIGASI 2 TAB: PASLON & TOKEN PESERTA -->
            <div class="ev-ws-tabs" role="tablist">
                <button type="button"
                        class="ev-ws-tab {{ $activeTab === 'paslon' ? 'is-active' : '' }}"
                        data-tab-target="paslon"
                        role="tab"
                        aria-selected="{{ $activeTab === 'paslon' ? 'true' : 'false' }}">
                    <i class="fas fa-user-friends"></i>
                    <span>Masukkan Paslon</span>
                    <span class="ev-ws-tab-pill">{{ $candidates->count() }}/{{ $maxCandidates }}</span>
                </button>
                <button type="button"
                        class="ev-ws-tab {{ $activeTab === 'token' ? 'is-active' : '' }}"
                        data-tab-target="token"
                        role="tab"
                        aria-selected="{{ $activeTab === 'token' ? 'true' : 'false' }}">
                    <i class="fas fa-key"></i>
                    <span>Token Peserta</span>
                    <span class="ev-ws-tab-pill">{{ $tokens->count() }}/{{ $maxVoters }}</span>
                </button>
            </div>

            <!-- ========================================================= -->
            <!-- PANEL TAB 1: MASUKKAN & KELOLA PASLON                     -->
            <!-- ========================================================= -->
            <div id="panel-paslon" class="ev-ws-panel" {{ $activeTab !== 'paslon' ? 'hidden' : '' }}>
                <div class="ev-ws-card">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4" style="gap:12px;">
                        <div>
                            <h4 style="color:#002691; font-weight:800; margin-bottom:2px;">Daftar Pasangan Calon</h4>
                            <p class="mb-0" style="font-size:13.5px; color:#6b7b93;">
                                Sisa slot pada {{ $election->package->name ?? 'paket ini' }}: <strong>{{ $remainingCandidates }} paslon</strong>.
                            </p>
                        </div>

                        @if (!$candidateQuotaReached)
                            <button type="button" id="toggle-add-paslon" class="ev-ws-btn-sm ev-ws-btn-primary" style="padding:11px 20px;">
                                <i class="fas fa-plus-circle"></i>
                                <span>{{ ($candidates->isEmpty() || $errors->any()) ? 'Sembunyikan Form' : 'Tambah Paslon Baru' }}</span>
                            </button>
                        @endif
                    </div>

                    @if ($candidateQuotaReached)
                        <div class="ev-ws-upgrade-strip mb-4">
                            <div style="font-size:14px; color:#7a003a;">
                                <strong><i class="fas fa-lock mr-1"></i> Batas {{ $election->package->name ?? 'Paket' }} tercapai ({{ $maxCandidates }}/{{ $maxCandidates }} Paslon).</strong>
                                @if ($hasUpgrade)
                                    Hapus salah satu paslon atau upgrade ke <strong>{{ $nextUpgradePackage->name }}</strong> untuk kapasitas hingga <strong>{{ $nextUpgradePackage->max_candidates }} Paslon</strong>.
                                @else
                                    Hapus salah satu paslon jika ingin mengganti dengan kandidat baru (Anda sudah berada di paket tertinggi).
                                @endif
                            </div>
                            @if ($hasUpgrade)
                                <a href="{{ route('paket.show', $nextUpgradePackage->slug) }}" class="ev-ws-btn-sm ev-ws-btn-primary">
                                    <i class="fas fa-arrow-up"></i> Upgrade ke {{ $nextUpgradePackage->name }}
                                </a>
                            @endif
                        </div>
                    @else
                        <!-- FORM TAMBAH PASLON (Otomatis terbuka jika paslon masih kosong) -->
                        <div id="form-add-paslon-wrap" class="ev-ws-form-box" {{ ($candidates->isNotEmpty() && !$errors->any()) ? 'hidden' : '' }}>
                            <h5 style="color:#002691; font-weight:800; margin-bottom:4px;">
                                <i class="fas fa-user-plus mr-1" style="color:#ff007a;"></i> Tambah Pasangan Calon Baru
                            </h5>
                            <p style="font-size:13px; color:#6b7b93; margin-bottom:20px;">
                                Kamu bisa upload foto langsung dari laptop/HP atau memilih foto bawaan sementara.
                            </p>

                            <form action="{{ route('panitia.paslon.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="election_id" value="{{ $election->id }}">

                                <div class="form-row">
                                    <div class="form-group col-md-3">
                                        <label>Nomor Urut *</label>
                                        <input type="text" name="number" class="form-control" value="{{ old('number', $nextNumber) }}" placeholder="01" required>
                                    </div>
                                    <div class="form-group col-md-9">
                                        <label>Motto Paslon</label>
                                        <input type="text" name="motto" class="form-control" value="{{ old('motto') }}" placeholder="Contoh: OSIS Bergerak, Prestasi Meningkat">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="p-3 mb-3" style="background:#fff; border:1px solid #e2eaf6; border-radius:12px;">
                                            <strong style="display:block; color:#002691; font-size:13.5px; margin-bottom:12px;">Calon Ketua OSIS</strong>
                                            <div class="form-group">
                                                <label>Nama Lengkap *</label>
                                                <input type="text" name="chairman_name" class="form-control" value="{{ old('chairman_name') }}" placeholder="Contoh: Ahmad Fauzi" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Kelas *</label>
                                                <input type="text" name="chairman_class" class="form-control" value="{{ old('chairman_class') }}" placeholder="Contoh: XI IPA 1" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Upload Foto (JPG/PNG, maks 10MB)</label>
                                                <input type="file" name="chairman_photo_file" class="form-control-file" accept="image/*">
                                            </div>
                                            <div class="form-group mb-0">
                                                <label>Atau Pilih Foto Bawaan</label>
                                                <select name="chairman_photo_preset" class="form-control form-control-sm">
                                                    @foreach ($presetPhotos as $ph)
                                                        <option value="{{ $ph }}" {{ old('chairman_photo_preset', 'paslon1.jpg') === $ph ? 'selected' : '' }}>{{ $ph }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="p-3 mb-3" style="background:#fff; border:1px solid #e2eaf6; border-radius:12px;">
                                            <strong style="display:block; color:#c4005d; font-size:13.5px; margin-bottom:12px;">Calon Wakil Ketua OSIS</strong>
                                            <div class="form-group">
                                                <label>Nama Lengkap *</label>
                                                <input type="text" name="vice_name" class="form-control" value="{{ old('vice_name') }}" placeholder="Contoh: Siti Rahma" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Kelas *</label>
                                                <input type="text" name="vice_class" class="form-control" value="{{ old('vice_class') }}" placeholder="Contoh: XI IPS 2" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Upload Foto (JPG/PNG, maks 10MB)</label>
                                                <input type="file" name="vice_photo_file" class="form-control-file" accept="image/*">
                                            </div>
                                            <div class="form-group mb-0">
                                                <label>Atau Pilih Foto Bawaan</label>
                                                <select name="vice_photo_preset" class="form-control form-control-sm">
                                                    @foreach ($presetPhotos as $ph)
                                                        <option value="{{ $ph }}" {{ old('vice_photo_preset', 'paslon5.jpg') === $ph ? 'selected' : '' }}>{{ $ph }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Visi</label>
                                    <textarea name="vision" class="form-control" rows="2" placeholder="Tuliskan visi pasangan calon...">{{ old('vision') }}</textarea>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>Misi (tulis 1 poin per baris)</label>
                                        <textarea name="mission_text" class="form-control" rows="3" placeholder="Misi pertama&#10;Misi kedua&#10;Misi ketiga">{{ old('mission_text') }}</textarea>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Program Kerja Unggulan (1 poin per baris)</label>
                                        <textarea name="program_kerja_text" class="form-control" rows="3" placeholder="Program unggulan 1&#10;Program unggulan 2">{{ old('program_kerja_text') }}</textarea>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>Pengalaman Ketua (opsional, 1 baris per poin)</label>
                                        <textarea name="chairman_experience_text" class="form-control" rows="2">{{ old('chairman_experience_text') }}</textarea>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Pengalaman Wakil (opsional, 1 baris per poin)</label>
                                        <textarea name="vice_experience_text" class="form-control" rows="2">{{ old('vice_experience_text') }}</textarea>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end" style="gap:10px;">
                                    <button type="submit" class="btn" style="padding:14px 28px;">
                                        <i class="fas fa-save mr-1"></i> Simpan Pasangan Calon
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif

                    <!-- DAFTAR KARTU PASLON -->
                    @if ($candidates->isEmpty())
                        <div class="text-center py-4" style="color:#6b7b93;">
                            <p class="mb-0">Belum ada pasangan calon yang ditambahkan. Isi formulir di atas untuk mulai memasukkan <strong>Paslon 01</strong>.</p>
                        </div>
                    @else
                        <div class="row">
                            @foreach ($candidates as $paslon)
                                <div class="col-lg-6 mb-4">
                                    <div class="ev-ws-paslon-card">
                                        <div>
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <span style="background:#17a2e5; color:#fff; font-size:12px; font-weight:800; padding:5px 12px; border-radius:6px; text-transform:uppercase;">
                                                    Paslon #{{ $paslon->number }}
                                                </span>
                                                <span style="background:#eaf7f0; color:#146c43; font-size:12px; font-weight:700; padding:4px 10px; border-radius:999px;">
                                                    {{ $paslon->votes_count }} Suara
                                                </span>
                                            </div>

                                            <div class="row text-center mb-3">
                                                <div class="col-6" style="border-right:1px solid #eef2f8;">
                                                    <img class="ev-ws-avatar" src="{{ asset('landing/img/' . $paslon->chairman_photo) }}" alt="{{ $paslon->chairman_name }}">
                                                    <h6 style="color:#002691; font-weight:800; margin-bottom:2px;">{{ $paslon->chairman_name }}</h6>
                                                    <div style="font-size:12px; color:#6b7b93;">Ketua &bull; {{ $paslon->chairman_class }}</div>
                                                </div>
                                                <div class="col-6">
                                                    <img class="ev-ws-avatar" src="{{ asset('landing/img/' . $paslon->vice_photo) }}" alt="{{ $paslon->vice_name }}">
                                                    <h6 style="color:#002691; font-weight:800; margin-bottom:2px;">{{ $paslon->vice_name }}</h6>
                                                    <div style="font-size:12px; color:#6b7b93;">Wakil &bull; {{ $paslon->vice_class }}</div>
                                                </div>
                                            </div>

                                            @if ($paslon->motto)
                                                <p class="text-center font-italic mb-2" style="color:#ff007a; font-size:13.5px; font-weight:700;">
                                                    &ldquo;{{ $paslon->motto }}&rdquo;
                                                </p>
                                            @endif

                                            <p class="mb-0" style="font-size:13.5px; color:#52647f;">
                                                <strong>Visi:</strong> {{ \Illuminate\Support\Str::limit($paslon->vision ?: 'Belum diisi.', 150) }}
                                            </p>
                                        </div>

                                        <!-- Aksi Edit (Inline Expandable — bebas bug modal & valid HTML5) & Hapus -->
                                        <div class="ev-ws-edit-details">
                                            <div class="d-flex justify-content-end align-items-center flex-wrap" style="gap:8px;">
                                                <button type="button" class="ev-ws-btn-sm ev-ws-btn-soft" data-toggle-edit="edit-paslon-{{ $paslon->id }}">
                                                    <i class="fas fa-edit"></i> <span>Edit Paslon</span>
                                                </button>
                                                <form action="{{ route('panitia.paslon.destroy', $paslon) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus Paslon #{{ $paslon->number }} ({{ addslashes($paslon->chairman_name) }} &amp; {{ addslashes($paslon->vice_name) }})?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="ev-ws-btn-sm ev-ws-btn-danger-soft">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </button>
                                                </form>
                                            </div>

                                            <div id="edit-paslon-{{ $paslon->id }}" class="mt-3 p-3" style="background:#f7faff; border:1px solid #d7e3f7; border-radius:12px;" hidden>
                                                <form action="{{ route('panitia.paslon.update', $paslon) }}" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')

                                                    <div class="form-row">
                                                        <div class="form-group col-4">
                                                            <label style="font-size:12px; font-weight:700;">No. Urut</label>
                                                            <input type="text" name="number" class="form-control form-control-sm" value="{{ $paslon->number }}" required>
                                                        </div>
                                                        <div class="form-group col-8">
                                                            <label style="font-size:12px; font-weight:700;">Motto</label>
                                                            <input type="text" name="motto" class="form-control form-control-sm" value="{{ $paslon->motto }}">
                                                        </div>
                                                    </div>

                                                    <div class="form-row">
                                                        <div class="form-group col-6">
                                                            <label style="font-size:12px; font-weight:700;">Nama Ketua</label>
                                                            <input type="text" name="chairman_name" class="form-control form-control-sm" value="{{ $paslon->chairman_name }}" required>
                                                        </div>
                                                        <div class="form-group col-6">
                                                            <label style="font-size:12px; font-weight:700;">Kelas Ketua</label>
                                                            <input type="text" name="chairman_class" class="form-control form-control-sm" value="{{ $paslon->chairman_class }}" required>
                                                        </div>
                                                    </div>

                                                    <div class="form-row">
                                                        <div class="form-group col-6">
                                                            <label style="font-size:12px; font-weight:700;">Ganti Foto Ketua</label>
                                                            <input type="file" name="chairman_photo_file" class="form-control-file" accept="image/*" style="font-size:12px;">
                                                        </div>
                                                        <div class="form-group col-6">
                                                            <label style="font-size:12px; font-weight:700;">Preset Foto Ketua</label>
                                                            <select name="chairman_photo_preset" class="form-control form-control-sm">
                                                                <option value="{{ $paslon->chairman_photo }}">Tetap ({{ basename($paslon->chairman_photo) }})</option>
                                                                @foreach ($presetPhotos as $ph)
                                                                    <option value="{{ $ph }}">{{ $ph }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-row">
                                                        <div class="form-group col-6">
                                                            <label style="font-size:12px; font-weight:700;">Nama Wakil</label>
                                                            <input type="text" name="vice_name" class="form-control form-control-sm" value="{{ $paslon->vice_name }}" required>
                                                        </div>
                                                        <div class="form-group col-6">
                                                            <label style="font-size:12px; font-weight:700;">Kelas Wakil</label>
                                                            <input type="text" name="vice_class" class="form-control form-control-sm" value="{{ $paslon->vice_class }}" required>
                                                        </div>
                                                    </div>

                                                    <div class="form-row">
                                                        <div class="form-group col-6">
                                                            <label style="font-size:12px; font-weight:700;">Ganti Foto Wakil</label>
                                                            <input type="file" name="vice_photo_file" class="form-control-file" accept="image/*" style="font-size:12px;">
                                                        </div>
                                                        <div class="form-group col-6">
                                                            <label style="font-size:12px; font-weight:700;">Preset Foto Wakil</label>
                                                            <select name="vice_photo_preset" class="form-control form-control-sm">
                                                                <option value="{{ $paslon->vice_photo }}">Tetap ({{ basename($paslon->vice_photo) }})</option>
                                                                @foreach ($presetPhotos as $ph)
                                                                    <option value="{{ $ph }}">{{ $ph }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <label style="font-size:12px; font-weight:700;">Visi</label>
                                                        <textarea name="vision" class="form-control form-control-sm" rows="2">{{ $paslon->vision }}</textarea>
                                                    </div>
                                                    <div class="form-group">
                                                        <label style="font-size:12px; font-weight:700;">Misi (1 poin per baris)</label>
                                                        <textarea name="mission_text" class="form-control form-control-sm" rows="3">{{ implode("\n", $paslon->mission ?? []) }}</textarea>
                                                    </div>
                                                    <div class="form-group">
                                                        <label style="font-size:12px; font-weight:700;">Program Kerja Unggulan (1 poin per baris)</label>
                                                        <textarea name="program_kerja_text" class="form-control form-control-sm" rows="2">{{ implode("\n", $paslon->program_kerja ?? []) }}</textarea>
                                                    </div>
                                                    <div class="form-row">
                                                        <div class="form-group col-6">
                                                            <label style="font-size:12px; font-weight:700;">Pengalaman Ketua</label>
                                                            <textarea name="chairman_experience_text" class="form-control form-control-sm" rows="2">{{ implode("\n", $paslon->chairman_experience ?? []) }}</textarea>
                                                        </div>
                                                        <div class="form-group col-6">
                                                            <label style="font-size:12px; font-weight:700;">Pengalaman Wakil</label>
                                                            <textarea name="vice_experience_text" class="form-control form-control-sm" rows="2">{{ implode("\n", $paslon->vice_experience ?? []) }}</textarea>
                                                        </div>
                                                    </div>

                                                    <button type="submit" class="ev-ws-btn-sm ev-ws-btn-navy w-100 justify-content-center">
                                                        <i class="fas fa-check"></i> Simpan Perubahan Paslon #{{ $paslon->number }}
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- ========================================================= -->
            <!-- PANEL TAB 2: TOKEN PESERTA (1x PAKAI) & TOKEN PANITIA     -->
            <!-- ========================================================= -->
            <div id="panel-token" class="ev-ws-panel" {{ $activeTab !== 'token' ? 'hidden' : '' }}>
                <div class="row mb-4">
                    <!-- Token Panitia -->
                    <div class="col-lg-5 mb-4 mb-lg-0">
                        <div class="ev-ws-panitia-token d-flex flex-column justify-content-between">
                            <div>
                                <span style="display:inline-block; background:rgba(255,255,255,0.18); font-size:11.5px; font-weight:700; padding:4px 12px; border-radius:999px; text-transform:uppercase; letter-spacing:.06em;">
                                    Berkali-kali Pakai
                                </span>
                                <h4 style="color:#fff; font-weight:800; margin:10px 0 6px;">Token Panitia</h4>
                                <p style="color:rgba(255,255,255,0.82); font-size:13.5px; margin-bottom:0;">
                                    Masukkan kode ini di halaman <strong>Masuk Peserta</strong> jika ingin uji coba / pratinjau bilik suara tanpa mengurangi kuota suara siswa.
                                </p>

                                <div class="ev-ws-token-display">
                                    <code id="ws-panitia-token">{{ $election->panitia_token }}</code>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap" style="gap:8px;">
                                <button type="button" class="ev-ws-btn-sm flex-fill justify-content-center" style="background:#fff; color:#002691;" data-copy-token="{{ $election->panitia_token }}">
                                    <i class="fas fa-copy"></i> <span>Salin Token</span>
                                </button>
                                <form action="{{ route('panitia.tokens.panitia.regenerate') }}" method="POST" onsubmit="return confirm('Acak ulang Token Panitia? Kode lama tidak akan berlaku lagi.')">
                                    @csrf
                                    <input type="hidden" name="election_id" value="{{ $election->id }}">
                                    <button type="submit" class="ev-ws-btn-sm" style="background:rgba(255,255,255,0.16); color:#fff; border-color:rgba(255,255,255,0.35);">
                                        <i class="fas fa-sync-alt"></i> Acak Ulang
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Generator Token Peserta 1x Pakai -->
                    <div class="col-lg-7">
                        <div class="ev-ws-card h-100 mb-0">
                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap:8px;">
                                <h5 style="color:#002691; font-weight:800; margin-bottom:0;">Buat Token Peserta (1x Pakai)</h5>
                                <span style="font-size:12.5px; font-weight:800; padding:4px 12px; border-radius:999px; background:{{ $voterQuotaReached ? '#ffe6f1' : '#eaf7f0' }}; color:{{ $voterQuotaReached ? '#c4005d' : '#146c43' }};">
                                    Sisa Kuota: {{ $remainingVoters }} / {{ $maxVoters }}
                                </span>
                            </div>

                            @if ($voterQuotaReached)
                                <div class="ev-ws-upgrade-strip mt-3">
                                    <div style="font-size:14px; color:#7a003a;">
                                        <strong><i class="fas fa-lock mr-1"></i> Batas {{ $election->package->name ?? 'Paket' }} tercapai ({{ $maxVoters }}/{{ $maxVoters }} Token).</strong>
                                        @if ($hasUpgrade)
                                            Hapus token yang belum dipakai atau upgrade ke <strong>{{ $nextUpgradePackage->name }}</strong> untuk kuota hingga <strong>{{ $nextUpgradePackage->max_voters }} Pemilih</strong>.
                                        @else
                                            Hapus token yang belum dipakai untuk membuat token baru (Anda sudah berada di paket tertinggi).
                                        @endif
                                    </div>
                                    @if ($hasUpgrade)
                                        <a href="{{ route('paket.show', $nextUpgradePackage->slug) }}" class="ev-ws-btn-sm ev-ws-btn-primary">
                                            <i class="fas fa-arrow-up"></i> Upgrade ke {{ $nextUpgradePackage->name }}
                                        </a>
                                    @endif
                                </div>
                            @else
                                <!-- Generate Massal -->
                                <form action="{{ route('panitia.tokens.batch') }}" method="POST" class="p-3 mb-3" style="background:#f7faff; border:1px solid #dce6f8; border-radius:12px;">
                                    @csrf
                                    <input type="hidden" name="election_id" value="{{ $election->id }}">
                                    <div style="font-size:13px; font-weight:800; color:#002691; margin-bottom:10px;">
                                        <i class="fas fa-magic mr-1" style="color:#ff007a;"></i> Generate Otomatis (Sekaligus)
                                    </div>
                                    <div class="form-row align-items-end">
                                        <div class="form-group col-sm-3 mb-2 mb-sm-0">
                                            <label style="font-size:12px; font-weight:700;">Jumlah</label>
                                            <input type="number" name="count" class="form-control form-control-sm" min="1" max="{{ $remainingVoters }}" value="{{ min(5, $remainingVoters) }}" required>
                                        </div>
                                        <div class="form-group col-sm-3 mb-2 mb-sm-0">
                                            <label style="font-size:12px; font-weight:700;">Awalan Kode</label>
                                            <input type="text" name="prefix" class="form-control form-control-sm" value="OSIS-">
                                        </div>
                                        <div class="form-group col-sm-3 mb-2 mb-sm-0">
                                            <label style="font-size:12px; font-weight:700;">Kelas Default</label>
                                            <input type="text" name="kelas_default" class="form-control form-control-sm" value="Siswa">
                                        </div>
                                        <div class="form-group col-sm-3 mb-0">
                                            <button type="submit" class="ev-ws-btn-sm ev-ws-btn-primary w-100 justify-content-center" style="height:31px;">
                                                Generate
                                            </button>
                                        </div>
                                    </div>
                                </form>

                                <!-- Tambah 1 Token Manual -->
                                <form action="{{ route('panitia.tokens.single') }}" method="POST" class="p-3" style="background:#fff; border:1px solid #e2eaf6; border-radius:12px;">
                                    @csrf
                                    <input type="hidden" name="election_id" value="{{ $election->id }}">
                                    <div style="font-size:13px; font-weight:800; color:#002691; margin-bottom:10px;">
                                        <i class="fas fa-plus mr-1" style="color:#146c43;"></i> Tambah 1 Token Per Siswa
                                    </div>
                                    <div class="form-row align-items-end">
                                        <div class="form-group col-sm-4 mb-2 mb-sm-0">
                                            <label style="font-size:12px; font-weight:700;">Nama Siswa</label>
                                            <input type="text" name="student_name" class="form-control form-control-sm" placeholder="Contoh: Raka Pratama">
                                        </div>
                                        <div class="form-group col-sm-3 mb-2 mb-sm-0">
                                            <label style="font-size:12px; font-weight:700;">Kelas</label>
                                            <input type="text" name="kelas" class="form-control form-control-sm" placeholder="X IPA 1">
                                        </div>
                                        <div class="form-group col-sm-3 mb-2 mb-sm-0">
                                            <label style="font-size:12px; font-weight:700;">Kode (opsional)</label>
                                            <input type="text" name="custom_token" class="form-control form-control-sm" placeholder="Otomatis">
                                        </div>
                                        <div class="form-group col-sm-2 mb-0">
                                            <button type="submit" class="ev-ws-btn-sm ev-ws-btn-navy w-100 justify-content-center" style="height:31px;">
                                                Tambah
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Tabel Daftar Token Peserta -->
                <div class="ev-ws-card">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap:12px;">
                        <div>
                            <h4 style="color:#002691; font-weight:800; margin-bottom:4px;">Daftar Token Peserta ({{ $tokens->count() }})</h4>
                            <div class="d-flex flex-wrap" style="gap:6px;">
                                <button type="button" class="ev-ws-filter-btn is-active" data-token-filter="all">Semua ({{ $tokens->count() }})</button>
                                <button type="button" class="ev-ws-filter-btn" data-token-filter="unused">Belum Dipakai ({{ $tokens->count() - $usedTokensCount }})</button>
                                <button type="button" class="ev-ws-filter-btn" data-token-filter="used">Sudah Memilih ({{ $usedTokensCount }})</button>
                            </div>
                        </div>

                        @if ($tokens->isNotEmpty())
                            <a href="{{ route('panitia.tokens.export', $isSuperAdmin ? ['election_id' => $election->id] : []) }}" class="ev-ws-btn-sm ev-ws-btn-green-soft">
                                <i class="fas fa-file-csv"></i> Download CSV Token
                            </a>
                        @endif
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover mb-0" style="font-size:14px;">
                            <thead style="background:#f5f8fd; color:#002691;">
                                <tr>
                                    <th>#</th>
                                    <th>Kode Token</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Status</th>
                                    <th>Waktu Memilih</th>
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($tokens as $idx => $t)
                                    <tr data-token-status="{{ $t->is_used ? 'used' : 'unused' }}">
                                        <td>{{ $idx + 1 }}</td>
                                        <td>
                                            <code style="font-size:14px; font-weight:800; color:#002691; background:#eef3fc; padding:3px 9px; border-radius:6px;">{{ $t->token }}</code>
                                        </td>
                                        <td>{{ $t->student_name ?: '-' }}</td>
                                        <td>{{ $t->kelas ?: '-' }}</td>
                                        <td>
                                            @if ($t->is_used)
                                                <span style="background:#eaf7f0; color:#146c43; font-size:12px; font-weight:700; padding:4px 10px; border-radius:999px;">Sudah Memilih</span>
                                            @else
                                                <span style="background:#fff4d6; color:#8a6100; font-size:12px; font-weight:700; padding:4px 10px; border-radius:999px;">Belum Dipakai</span>
                                            @endif
                                        </td>
                                        <td style="font-size:13px; color:#6b7b93;">{{ $t->used_at ? $t->used_at->format('d M Y H:i') : '-' }}</td>
                                        <td class="text-right text-nowrap">
                                            @if (!$t->is_used)
                                                <button type="button" class="ev-ws-btn-sm ev-ws-btn-soft mr-1" style="padding:5px 10px; font-size:12px;" data-copy-token="{{ $t->token }}">
                                                    <i class="fas fa-copy"></i> <span>Salin</span>
                                                </button>
                                                <form action="{{ route('panitia.tokens.destroy', $t) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus token {{ $t->token }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="ev-ws-btn-sm ev-ws-btn-danger-soft" style="padding:5px 10px; font-size:12px;">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <span style="font-size:12px; color:#8a99ad;"><i class="fas fa-lock mr-1"></i>Terkunci</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">
                                            Belum ada token peserta. Gunakan form <strong>Generate Otomatis</strong> atau <strong>Tambah 1 Token</strong> di atas untuk membuat undangan siswa.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
    (function () {
        // 1. Switcher 2 Tab (Paslon & Token Peserta)
        var tabButtons = document.querySelectorAll('[data-tab-target]');
        var panels = {
            paslon: document.getElementById('panel-paslon'),
            token: document.getElementById('panel-token')
        };

        tabButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var target = btn.getAttribute('data-tab-target');
                tabButtons.forEach(function (b) {
                    var active = b.getAttribute('data-tab-target') === target;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-selected', active ? 'true' : 'false');
                });
                Object.keys(panels).forEach(function (key) {
                    if (panels[key]) {
                        panels[key].hidden = (key !== target);
                    }
                });
                if (window.history && window.history.replaceState) {
                    var url = new URL(window.location.href);
                    url.searchParams.set('tab', target);
                    window.history.replaceState({}, '', url.toString());
                }
            });
        });

        // 2. Toggle Form Tambah Paslon
        var toggleBtn = document.getElementById('toggle-add-paslon');
        var formWrap = document.getElementById('form-add-paslon-wrap');
        if (toggleBtn && formWrap) {
            toggleBtn.addEventListener('click', function () {
                var willShow = formWrap.hidden;
                formWrap.hidden = !willShow;
                var label = toggleBtn.querySelector('span');
                if (label) {
                    label.textContent = willShow ? 'Sembunyikan Form' : 'Tambah Paslon Baru';
                }
                if (willShow) {
                    formWrap.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            });
        }

        // 2b. Toggle Form Edit Paslon (inline, bebas bug modal & Safari summary)
        document.querySelectorAll('[data-toggle-edit]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var box = document.getElementById(btn.getAttribute('data-toggle-edit'));
                if (!box) return;
                var willShow = box.hidden;
                box.hidden = !willShow;
                var label = btn.querySelector('span');
                if (label) {
                    label.textContent = willShow ? 'Tutup Edit' : 'Edit Paslon';
                }
            });
        });

        // 3. Tombol Salin Token (1 klik)
        document.querySelectorAll('[data-copy-token]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var code = btn.getAttribute('data-copy-token');
                var label = btn.querySelector('span');
                var done = function () {
                    if (!label) return;
                    var orig = label.textContent;
                    label.textContent = 'Tersalin!';
                    setTimeout(function () { label.textContent = orig; }, 1400);
                };
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(code).then(done);
                } else {
                    var temp = document.createElement('input');
                    temp.value = code;
                    document.body.appendChild(temp);
                    temp.select();
                    document.execCommand('copy');
                    document.body.removeChild(temp);
                    done();
                }
            });
        });

        // 4. Filter Status Token
        var filterBtns = document.querySelectorAll('[data-token-filter]');
        var rows = document.querySelectorAll('tr[data-token-status]');
        filterBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var mode = btn.getAttribute('data-token-filter');
                filterBtns.forEach(function (b) { b.classList.toggle('is-active', b === btn); });
                rows.forEach(function (row) {
                    row.style.display = (mode === 'all' || row.getAttribute('data-token-status') === mode) ? '' : 'none';
                });
            });
        });
    })();
</script>
@endpush
