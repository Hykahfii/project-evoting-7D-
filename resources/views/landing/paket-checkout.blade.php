@extends('landing.layouts.app')

@section('title', $package->name . ' — Detail Paket & Pembayaran QRIS')

@push('styles')
<style>
    .ev-subpage-hero {
        background: linear-gradient(135deg, #002691 0%, #3a1c71 60%, #ff007a 100%);
        padding: 155px 0 70px;
        color: #fff;
    }
    .ev-subpage-hero h1 {
        color: #fff;
        font-weight: 800;
        font-size: clamp(1.9rem, 3.6vw, 2.7rem);
        margin-bottom: 10px;
    }
    .ev-card-box {
        background: #fff;
        border: 1px solid #e3ebf6;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 38, 145, 0.06);
    }
    .ev-spec-box {
        background: #f5f8ff;
        border: 1px solid #dce6f8;
        border-radius: 12px;
        padding: 18px;
        text-align: center;
    }
    .ev-spec-box strong {
        display: block;
        font-size: 26px;
        color: #002691;
        font-weight: 800;
    }
    .ev-spec-box span {
        font-size: 13px;
        color: #5b6b84;
    }
</style>
@endpush

@section('content')
<section class="ev-subpage-hero">
    <div class="container">
        <span style="display:inline-block; background:rgba(255,255,255,0.18); padding:6px 14px; border-radius:999px; font-size:12px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; margin-bottom:12px;">
            {{ $isUpgrade ? 'Upgrade Paket Langganan' : 'Detail Paket & Checkout QRIS' }}
        </span>
        <h1>{{ $package->name }}</h1>
        <p style="color:rgba(255,255,255,0.88); max-width:680px; margin-bottom:0;">{{ $package->description }}</p>
    </div>
</section>

<section class="pt-70 pb-90" style="background:#f7f9fc;">
    <div class="container">
        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <strong>Periksa kembali input Anda:</strong>
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($isCurrentPackage)
            <div class="alert alert-success mb-4">
                <strong>Paket Ini Sudah Aktif!</strong> Pemilihan <strong>{{ $userElection->school_name }}</strong> saat ini sudah menggunakan <strong>{{ $package->name }}</strong>.
                Token Panitia Anda: <code>{{ $userElection->panitia_token }}</code>.
            </div>
        @endif

        <div class="row">
            <!-- Kiri: Keistimewaan & Kuota Paket -->
            <div class="col-lg-6 mb-4">
                <div class="ev-card-box h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span style="font-size:13px; font-weight:700; color:#ff007a; text-transform:uppercase;">Fitur yang Terbuka</span>
                        <span style="font-size:26px; font-weight:800; color:#002691;">{{ $package->formattedPrice() }}</span>
                    </div>

                    <div class="row mb-4">
                        <div class="col-6">
                            <div class="ev-spec-box">
                                <strong>{{ $package->max_voters }}</strong>
                                <span>Maks. Pemilih (Token 1x)</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="ev-spec-box">
                                <strong>{{ $package->max_candidates }}</strong>
                                <span>Maks. Pasangan Calon</span>
                            </div>
                        </div>
                    </div>

                    <h5 style="color:#002691; font-weight:700;" class="mb-3">Keuntungan Paket Ini:</h5>
                    <ul style="list-style:none; padding:0; margin:0 0 24px;">
                        @foreach (($package->features ?? []) as $feat)
                            <li class="d-flex align-items-start mb-2" style="gap:10px; color:#3d4f6a;">
                                <i class="fas fa-check-circle mt-1" style="color:#ff007a;"></i>
                                <span>{{ $feat }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <div style="border-top:1px solid #e6edf7; padding-top:18px;">
                        <small style="color:#6b7b93; display:block; margin-bottom:10px;">Bandingkan dengan paket lain:</small>
                        <div class="d-flex flex-wrap" style="gap:10px;">
                            @foreach ($allPackages as $other)
                                <a href="{{ route('paket.show', $other->slug) }}"
                                   class="btn btn-sm"
                                   style="padding:10px 16px; font-size:13px; background:{{ $other->id === $package->id ? '#002691' : '#e9eef7' }}; color:{{ $other->id === $package->id ? '#fff' : '#002691' }};">
                                    {{ $other->name }} ({{ $other->formattedPrice() }})
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kanan: Form Konfirmasi & Lanjut QRIS -->
            <div class="col-lg-6 mb-4">
                <div class="ev-card-box">
                    <h4 style="color:#002691; font-weight:800;" class="mb-2">
                        {{ $isUpgrade ? 'Konfirmasi Upgrade via QRIS' : 'Formulir Aktivasi Paket (QRIS)' }}
                    </h4>
                    <p style="color:#5b6b84; font-size:14px;" class="mb-4">
                        Setelah pembayaran QRIS lunas, akun Panitia akan terkunci pada <strong>{{ $package->name }}</strong> dan langsung mendapatkan <strong>Token Panitia</strong>.
                    </p>

                    <form action="{{ route('paket.checkout', $package->slug) }}" method="POST">
                        @csrf

                        @guest
                            <div class="p-3 mb-4" style="background:#f5f8ff; border-radius:12px; border:1px solid #dce6f8;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong style="color:#002691; font-size:14px;">Buat Akun Panitia Baru</strong>
                                    <a href="{{ route('panitia.login') }}" style="font-size:13px; color:#ff007a; font-weight:700;">Sudah punya akun? Login</a>
                                </div>

                                <div class="form-group mb-3">
                                    <label style="font-size:13px; font-weight:600;">Nama Lengkap Panitia</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Ketua Panitia OSIS" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label style="font-size:13px; font-weight:600;">Email Panitia</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="panitia@sekolah.sch.id" required>
                                </div>

                                <div class="form-group mb-0">
                                    <label style="font-size:13px; font-weight:600;">Password</label>
                                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                                </div>
                            </div>
                        @else
                            <div class="p-3 mb-4" style="background:#eef7f1; border-radius:12px; border:1px solid #cbe7d5; font-size:14px; color:#1f5c3a;">
                                <i class="fas fa-user-check mr-1"></i> Login sebagai Panitia: <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }})
                            </div>
                        @endguest

                        <div class="form-group mb-3">
                            <label style="font-size:14px; font-weight:700; color:#142f55;">Nama Sekolah / Instansi</label>
                            <input type="text" name="school_name" class="form-control" value="{{ old('school_name', $userElection->school_name ?? auth()->user()->school_name ?? '') }}" placeholder="Contoh: SMA Nusantara" required>
                        </div>

                        <div class="form-group mb-4">
                            <label style="font-size:14px; font-weight:700; color:#142f55;">Judul Kegiatan Pemilihan</label>
                            <input type="text" name="election_title" class="form-control" value="{{ old('election_title', $userElection->title ?? 'Pemilihan Ketua & Wakil Ketua OSIS 2026') }}" required>
                        </div>

                        <div class="d-flex justify-content-between align-items-center p-3 mb-4" style="background:#f8fafd; border-radius:12px; border:1px dashed #c8d6eb;">
                            <div>
                                <span style="font-size:12px; color:#6b7b93; display:block;">Metode Pembayaran</span>
                                <strong style="color:#002691;"><i class="fas fa-qrcode mr-1"></i> QRIS (Instan)</strong>
                            </div>
                            <div class="text-right">
                                <span style="font-size:12px; color:#6b7b93; display:block;">Total Bayar</span>
                                <strong style="font-size:20px; color:#ff007a;">{{ $package->formattedPrice() }}</strong>
                            </div>
                        </div>

                        <button type="submit" class="btn w-100 text-center">
                            <i class="fas fa-qrcode mr-1"></i> Lanjut ke Pembayaran QRIS
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
