@extends('landing.layouts.app')

@section('title', 'Atur Judul & Jadwal Pemilihan — Portal Panitia E-Voting')

@push('styles')
<style>
    .ev-sched-hero {
        background: linear-gradient(135deg, #002691 0%, #0a43c6 58%, #ff007a 100%);
        padding: 130px 0 60px;
        color: #fff;
    }
    .ev-sched-hero h1 {
        color: #fff;
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 8px;
    }
    .ev-sched-section {
        background: #f5f8ff;
        padding: 50px 0 85px;
    }
    .ev-sched-card {
        background: #fff;
        border: 1px solid #e2eaf6;
        border-radius: 18px;
        padding: 32px;
        box-shadow: 0 12px 32px rgba(0, 38, 145, 0.06);
    }
    .ev-sched-card label {
        font-size: 13.5px;
        font-weight: 700;
        color: #142f55;
        margin-bottom: 6px;
    }
    .ev-sched-card .form-control {
        border-radius: 10px;
        border: 1px solid #cfdced;
        font-size: 14.5px;
        padding: 10px 14px;
        height: auto;
    }
    .ev-sched-card .form-control:focus {
        border-color: #ff007a;
        box-shadow: 0 0 0 3px rgba(255, 0, 122, 0.12);
    }
    .ev-sched-preview {
        background: #f7faff;
        border: 1px dashed #b9cceb;
        border-radius: 14px;
        padding: 18px 20px;
    }
</style>
@endpush

@section('content')
<section class="ev-sched-hero">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end" style="gap: 16px;">
            <div>
                <span style="display:inline-block; background:rgba(255,255,255,0.18); padding:6px 14px; border-radius:999px; font-size:12px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; margin-bottom:10px;">
                    Portal Panitia &bull; {{ $election->school_name }}
                </span>
                <h1>Atur Judul, Instansi &amp; Jadwal Pemilihan</h1>
                <p style="color:rgba(255,255,255,0.88); margin-bottom:0; max-width:640px;">
                    Sesuaikan nama sekolah/organisasi, judul kegiatan, dan waktu pelaksanaan voting. Perubahan akan langsung tampil pada Halaman Utama dan hitung mundur (countdown) Anda.
                </p>
            </div>
            <a href="{{ route('panitia.paslon.index') }}" class="btn" style="background:rgba(255,255,255,0.18); border:1px solid rgba(255,255,255,0.45); padding:12px 20px;">
                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Kelola Paslon
            </a>
        </div>
    </div>
</section>

<section class="ev-sched-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-4" style="border-radius:12px;">
                        <strong>Berhasil!</strong> {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show mb-4" style="border-radius:12px;">
                        <strong>Gagal!</strong> {{ session('error') }}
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

                <div class="ev-sched-card">
                    <div class="ev-sched-preview mb-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap:10px;">
                            <div>
                                <small class="text-muted d-block">Paket Aktif Saat Ini</small>
                                <strong style="color:#002691; font-size:16px;">{{ $election->package->name ?? 'Paket Aktif' }}</strong>
                            </div>
                            <div class="text-md-right">
                                <small class="text-muted d-block">Jadwal Tersimpan</small>
                                <strong style="color:#142f55; font-size:14px;">
                                    @if ($election->start_time && $election->end_time)
                                        {{ $election->start_time->translatedFormat('d M Y, H:i') }} &ndash; {{ $election->end_time->translatedFormat('d M Y, H:i') }} WIB
                                    @else
                                        Belum diatur
                                    @endif
                                </strong>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('panitia.jadwal.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="school_name">Nama Sekolah / Organisasi / Instansi</label>
                            <input
                                type="text"
                                id="school_name"
                                name="school_name"
                                class="form-control @error('school_name') is-invalid @enderror"
                                value="{{ old('school_name', $election->school_name) }}"
                                placeholder="Contoh: SMK Negeri 2 Pati"
                                required
                            >
                            @error('school_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-8">
                                <label for="title">Judul Kegiatan Pemilihan</label>
                                <input
                                    type="text"
                                    id="title"
                                    name="title"
                                    class="form-control @error('title') is-invalid @enderror"
                                    value="{{ old('title', $election->title) }}"
                                    placeholder="Contoh: Pemilihan Ketua & Wakil Ketua OSIS"
                                    required
                                >
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group col-md-4">
                                <label for="period">Periode / Tahun</label>
                                <input
                                    type="text"
                                    id="period"
                                    name="period"
                                    class="form-control @error('period') is-invalid @enderror"
                                    value="{{ old('period', $election->period) }}"
                                    placeholder="Contoh: 2026/2027"
                                >
                                @error('period')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-row mt-2">
                            <div class="form-group col-md-6">
                                <label for="start_time">Waktu Pembukaan Voting</label>
                                <input
                                    type="datetime-local"
                                    id="start_time"
                                    name="start_time"
                                    class="form-control @error('start_time') is-invalid @enderror"
                                    value="{{ old('start_time', $election->start_time ? $election->start_time->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
                                    required
                                >
                                @error('start_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="end_time">Waktu Penutupan Voting</label>
                                <input
                                    type="datetime-local"
                                    id="end_time"
                                    name="end_time"
                                    class="form-control @error('end_time') is-invalid @enderror"
                                    value="{{ old('end_time', $election->end_time ? $election->end_time->format('Y-m-d\TH:i') : now()->addDays(3)->format('Y-m-d\TH:i')) }}"
                                    required
                                >
                                @error('end_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex flex-wrap justify-content-between align-items-center mt-4 pt-3 border-top" style="gap:12px;">
                            <a href="{{ route('Home') }}" class="text-muted font-weight-bold" style="font-size:14px;">
                                <i class="fas fa-home mr-1"></i> Lihat Halaman Utama
                            </a>
                            <button type="submit" class="btn" style="padding:13px 28px;">
                                <i class="fas fa-save mr-1"></i> Simpan Pengaturan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
