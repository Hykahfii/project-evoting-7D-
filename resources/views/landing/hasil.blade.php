@extends('landing.layouts.app')

@section('title', 'Hasil Pemilihan OSIS — ' . ($election->school_name ?? 'E-Voting OSIS'))

@push('styles')
<style>
    .ev-hasil-hero {
        background: linear-gradient(135deg, #002691 0%, #3a1c71 60%, #ff007a 100%);
        padding: 150px 0 65px;
        color: #fff;
    }
    .ev-hasil-card {
        background: #fff;
        border: 1px solid #e3ebf6;
        border-radius: 18px;
        padding: 32px;
        box-shadow: 0 12px 32px rgba(0, 38, 145, 0.06);
    }
    .ev-stat-tile {
        background: #f5f8ff;
        border: 1px solid #dce6f8;
        border-radius: 14px;
        padding: 20px;
        text-align: center;
    }
    .ev-stat-tile strong {
        display: block;
        font-size: 28px;
        font-weight: 800;
        color: #002691;
    }
    .ev-stat-tile span {
        font-size: 13px;
        color: #5b6b84;
    }
    .ev-progress-track {
        width: 100%;
        height: 14px;
        background: #edf2fa;
        border-radius: 999px;
        overflow: hidden;
    }
    .ev-progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #002691, #ff007a);
        border-radius: 999px;
    }
</style>
@endpush

@section('content')
<section class="ev-hasil-hero">
    <div class="container">
        <span style="display:inline-block; background:rgba(255,255,255,0.18); padding:6px 14px; border-radius:999px; font-size:12px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; margin-bottom:10px;">
            {{ $canViewLive ? 'Akses Eksklusif Panitia / Admin' : 'Status Pengumuman Resmi' }}
        </span>
        <h1 style="color:#fff; font-weight:800; margin-bottom:8px;">Hasil Pemilihan OSIS</h1>
        <p style="color:rgba(255,255,255,0.88); margin-bottom:0;">
            {{ $election->school_name ?? (auth()->user()->school_name ?? 'SMA Nusantara') }} • Periode {{ $election->period ?? '2026/2027' }}
        </p>
    </div>
</section>

<section class="pt-60 pb-90" style="background:#f6f9fd;">
    <div class="container">
        @if (session('just_voted'))
            <div class="alert alert-success p-4 mb-4" style="border-radius:14px;">
                <h5 class="mb-1" style="font-weight:800;"><i class="fas fa-check-circle mr-1"></i> Terima kasih! Suaramu telah terekam secara sah.</h5>
                <p class="mb-0" style="font-size:14px;">
                    Token <strong>{{ session('voted_token') }}</strong> sekarang telah dikunci (1x pakai) agar tidak dapat digunakan kembali.
                </p>
            </div>
        @endif

        @if ($canViewLive && !$election)
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="ev-hasil-card text-center py-5">
                        <h3 style="color:#002691; font-weight:800; margin-bottom:10px;">Belum Ada Paket Aktif</h3>
                        <p style="color:#5b6b84; margin-bottom:24px;">
                            Pilih Paket A atau Paket B dan selesaikan pembayaran QRIS untuk mulai menjalankan pemilihan dan memantau hasil suara real-time.
                        </p>
                        <a href="{{ route('Home') }}#paket-langganan" class="btn">
                            <i class="fas fa-qrcode mr-1"></i> Pilih Paket Langganan
                        </a>
                    </div>
                </div>
            </div>
        @elseif ($canViewLive && $election)
            <!-- TAMPILAN KHUSUS PANITIA & SUPER ADMIN (REAL-TIME DB) -->
            <div class="ev-hasil-card mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4" style="gap:12px;">
                    <div>
                        <h4 style="color:#002691; font-weight:800; margin-bottom:4px;">Rekapitulasi Suara Real-Time</h4>
                        <span style="font-size:13.5px; color:#5b6b84;">
                            Paket Aktif: <strong>{{ $election->package->name ?? '-' }}</strong>
                            (Kuota: {{ $totalTokens }}/{{ $election->package->max_voters ?? 10 }} Token • {{ $results->count() }}/{{ $election->package->max_candidates ?? 4 }} Paslon)
                        </span>
                    </div>
                    <div class="d-flex flex-wrap align-items-center" style="gap:12px;">
                        <div class="text-md-right">
                            <span style="font-size:12px; color:#6b7b93; display:block;">Token Panitia (Berkali-kali Pakai)</span>
                            <code style="font-size:15px; font-weight:800; color:#ff007a;">{{ $election->panitia_token }}</code>
                        </div>
                        <a href="{{ route('panitia.paslon.index') }}" class="btn btn-sm" style="padding:10px 16px; background:#002691;">
                            <i class="fas fa-user-plus mr-1"></i> Kelola Paslon &amp; Token
                        </a>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4 mb-3">
                        <div class="ev-stat-tile">
                            <strong>{{ $totalVotes }}</strong>
                            <span>Total Suara Masuk</span>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="ev-stat-tile">
                            <strong>{{ $usedTokens }} / {{ $totalTokens }}</strong>
                            <span>Token Peserta Terpakai</span>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="ev-stat-tile">
                            <strong>{{ $participationRate }}%</strong>
                            <span>Tingkat Partisipasi</span>
                        </div>
                    </div>
                </div>

                @forelse ($results as $rank => $paslon)
                    <div class="p-3 mb-3" style="border:1px solid #e4ebf5; border-radius:14px; background:#fbfdff;">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-2" style="gap:10px;">
                            <div class="d-flex align-items-center" style="gap:12px;">
                                <span style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:10px; background:{{ $rank === 0 ? '#ff007a' : '#002691' }}; color:#fff; font-weight:800; font-size:14px;">
                                    #{{ $paslon->number }}
                                </span>
                                <div>
                                    <strong style="color:#002691; font-size:15px;">{{ $paslon->chairman_name }} &amp; {{ $paslon->vice_name }}</strong>
                                    <div style="font-size:12.5px; color:#6b7b93;">{{ $paslon->chairman_class }} &bull; {{ $paslon->vice_class }}</div>
                                </div>
                            </div>
                            <div class="text-right">
                                <strong style="font-size:20px; color:#002691;">{{ $paslon->votes_count }} Suara</strong>
                                <span style="font-size:13px; color:#ff007a; font-weight:700; margin-left:6px;">({{ $paslon->percentage }}%)</span>
                            </div>
                        </div>
                        <div class="ev-progress-track">
                            <div class="ev-progress-fill" style="width: {{ $paslon->percentage }}%;"></div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <p class="text-muted mb-3">Belum ada pasangan calon untuk dihitung suaranya.</p>
                        <a href="{{ route('panitia.paslon.index') }}" class="btn">
                            <i class="fas fa-user-plus mr-1"></i> Masukkan Paslon Sekarang
                        </a>
                    </div>
                @endforelse

                @if (isset($nextUpgradePackage) && $nextUpgradePackage)
                    <div class="p-3 mt-4 d-flex flex-wrap justify-content-between align-items-center" style="background:#fff5fa; border:1px solid #ffd1e6; border-radius:12px; gap:12px;">
                        <div style="font-size:14px; color:#7a003a;">
                            <strong>Butuh kapasitas lebih dari {{ $election->package->max_voters ?? 0 }} pemilih atau {{ $election->package->max_candidates ?? 0 }} paslon?</strong> Upgrade ke <strong>{{ $nextUpgradePackage->name }}</strong> untuk {{ $nextUpgradePackage->max_voters }} pemilih &amp; {{ $nextUpgradePackage->max_candidates }} paslon.
                        </div>
                        <a href="{{ route('paket.show', $nextUpgradePackage->slug) }}" class="btn btn-sm" style="padding:10px 18px;">
                            <i class="fas fa-arrow-up mr-1"></i> Upgrade ke {{ $nextUpgradePackage->name }}
                        </a>
                    </div>
                @endif
            </div>
        @else
            <!-- TAMPILAN PESERTA / PUBLIK (TERKUNCI SESUAI ATURAN DOSEN) -->
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="ev-hasil-card text-center py-5">
                        <div style="display:inline-flex; align-items:center; justify-content:center; width:74px; height:74px; border-radius:50%; background:#fff0f7; color:#ff007a; font-size:30px; margin-bottom:18px;">
                            <i class="fas fa-lock"></i>
                        </div>
                        <h3 style="color:#002691; font-weight:800; margin-bottom:10px;">Hasil Pemilihan Belum Diumumkan</h3>
                        <p style="color:#5b6b84; max-width:500px; margin:0 auto 24px; line-height:1.7;">
                            Untuk menjaga kerahasiaan dan objektivitas selama masa pemungutan suara (<strong>15–18 Desember 2026</strong>), rekapitulasi suara sementara hanya dapat diakses oleh <strong>Panitia OSIS</strong> melalui login akun Panitia.
                        </p>
                        <div class="d-flex justify-content-center flex-wrap" style="gap:12px;">
                            <a href="{{ route('Home') }}" class="btn">Kembali ke Beranda</a>
                            <a href="{{ route('panitia.login') }}" class="btn" style="background:#002691;">
                                <i class="fas fa-user-shield mr-1"></i> Login Panitia
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
