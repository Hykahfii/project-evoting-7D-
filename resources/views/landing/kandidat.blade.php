@extends('landing.layouts.app')

@section('title', 'Daftar Pasangan Calon — ' . ($election->school_name ?? 'E-Voting OSIS'))

@push('styles')
<style>
    .ev-kandidat-hero {
        background: linear-gradient(135deg, #002691 0%, #3a1c71 60%, #ff007a 100%);
        padding: 150px 0 65px;
        color: #fff;
    }
    .ev-paslon-card {
        background: #fff;
        border: 1px solid #e4ebf5;
        border-radius: 18px;
        padding: 32px 28px;
        height: 100%;
        position: relative;
        box-shadow: 0 10px 28px rgba(0, 38, 145, 0.06);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .ev-paslon-badge {
        position: absolute;
        top: 20px;
        right: 20px;
        background: #17a2e5;
        color: #fff;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .06em;
        padding: 6px 14px;
        border-radius: 6px;
        text-transform: uppercase;
    }
    .ev-paslon-photo {
        width: 112px;
        height: 112px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #f0f4fa;
        box-shadow: 0 6px 16px rgba(0, 38, 145, 0.12);
        margin-bottom: 12px;
    }
    .ev-role-chip {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 4px;
    }
    .ev-role-ketua { background: #eaf0ff; color: #002691; }
    .ev-role-wakil { background: #ffeaf4; color: #c4005d; }
    .ev-session-bar {
        background: #fff;
        border: 1px solid #dce6f8;
        border-left: 4px solid #ff007a;
        border-radius: 12px;
        padding: 16px 22px;
        margin-bottom: 32px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
</style>
@endpush

@section('content')
<section class="ev-kandidat-hero">
    <div class="container">
        <span style="display:inline-block; background:rgba(255,255,255,0.18); padding:6px 14px; border-radius:999px; font-size:12px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; margin-bottom:10px;">
            {{ $election->school_name ?? (auth()->user()->school_name ?? 'E-Voting OSIS') }} • Periode {{ $election->period ?? '2026/2027' }}
        </span>
        <h1 style="color:#fff; font-weight:800; margin-bottom:8px;">Daftar Pasangan Calon OSIS</h1>
        <p style="color:rgba(255,255,255,0.88); margin-bottom:0;">
            Pelajari visi, misi, dan program kerja setiap pasangan calon sebelum menggunakan hak suaramu di Bilik Suara.
        </p>
    </div>
</section>

<section class="pt-60 pb-90" style="background:#f6f9fd;">
    <div class="container">
        @if (session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif
        @if (session('info'))
            <div class="alert alert-info mb-4">{{ session('info') }}</div>
        @endif

        @if (!$election && $isPanitiaLogin)
            <div class="ev-paslon-card text-center py-5">
                <h4 style="color:#002691; font-weight:800;">Belum Ada Paket Aktif</h4>
                <p class="text-muted mb-4">Pilih Paket A atau Paket B dan selesaikan pembayaran QRIS untuk mulai memasukkan pasangan calon sekolahmu.</p>
                <div>
                    <a href="{{ route('Home') }}#paket-langganan" class="btn">
                        <i class="fas fa-qrcode mr-1"></i> Pilih Paket Langganan
                    </a>
                </div>
            </div>
        @else
            <div class="ev-session-bar">
                <div>
                    @if ($votingRole === 'voter')
                        <strong style="color:#002691;">Peserta Terverifikasi:</strong>
                        {{ session('voter_name') }} ({{ session('voter_kelas') }}) — Token <code>{{ session('active_token_code') }}</code> (1x Pakai)
                    @elseif ($votingRole === 'panitia_token')
                        <strong style="color:#002691;">Mode Pratinjau Panitia:</strong>
                        Token <code>{{ session('active_token_code') }}</code> (Berkali-kali Pakai)
                    @elseif ($isPanitiaLogin)
                        <strong style="color:#002691;">Login Panitia:</strong>
                        {{ auth()->user()->name }} • Paket Aktif: <strong>{{ $election->package->name ?? '-' }}</strong>
                        ({{ $candidates->count() }}/{{ $election->package->max_candidates ?? 4 }} Paslon)
                    @endif
                </div>
                <div class="d-flex flex-wrap" style="gap:10px;">
                    @if ($isPanitiaLogin && !$votingRole)
                        <a href="{{ route('panitia.paslon.index') }}" class="btn" style="padding:12px 20px; background:#002691;">
                            <i class="fas fa-user-plus mr-1"></i> Kelola Paslon &amp; Token
                        </a>
                    @endif
                    @if ($candidates->isNotEmpty())
                        <a href="{{ route('bilik-suara') }}" class="btn" style="padding:12px 22px;">
                            <i class="far fa-check-square mr-1"></i> Masuk Bilik Suara
                        </a>
                    @endif
                    @if ($votingRole)
                        <form action="{{ route('voter.gate.leave') }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn" style="padding:12px 18px; background:#e9eef7; color:#002691;">Keluar Token</button>
                        </form>
                    @endif
                </div>
            </div>

            @if ($candidates->isEmpty())
                <div class="ev-paslon-card text-center py-5">
                    <h4 style="color:#002691; font-weight:800;">Belum Ada Pasangan Calon</h4>
                    <p class="text-muted mb-{{ ($isPanitiaLogin && !$votingRole) ? '4' : '0' }}">
                        Panitia belum menambahkan pasangan calon pada pemilihan ini.
                    </p>
                    @if ($isPanitiaLogin && !$votingRole)
                        <div>
                            <a href="{{ route('panitia.paslon.index') }}" class="btn">
                                <i class="fas fa-user-plus mr-1"></i> Masukkan Paslon Sekarang
                            </a>
                        </div>
                    @endif
                </div>
            @else
                <div class="row">
                    @foreach ($candidates as $paslon)
                        <div class="col-lg-6 mb-4">
                            <div class="ev-paslon-card">
                                <span class="ev-paslon-badge">Paslon {{ $paslon->number }}</span>

                                <div>
                                    <div class="row text-center mt-2">
                                        <div class="col-6" style="border-right:1px solid #eef2f8;">
                                            <img class="ev-paslon-photo" src="{{ asset('landing/img/' . $paslon->chairman_photo) }}" alt="{{ $paslon->chairman_name }}">
                                            <h5 style="color:#002691; font-weight:800; margin-bottom:6px;">{{ $paslon->chairman_name }}</h5>
                                            <span class="ev-role-chip ev-role-ketua">Calon Ketua</span>
                                            <div style="font-size:13px; color:#6b7b93; font-weight:600;">{{ $paslon->chairman_class }}</div>
                                        </div>
                                        <div class="col-6">
                                            <img class="ev-paslon-photo" src="{{ asset('landing/img/' . $paslon->vice_photo) }}" alt="{{ $paslon->vice_name }}">
                                            <h5 style="color:#002691; font-weight:800; margin-bottom:6px;">{{ $paslon->vice_name }}</h5>
                                            <span class="ev-role-chip ev-role-wakil">Calon Wakil Ketua</span>
                                            <div style="font-size:13px; color:#6b7b93; font-weight:600;">{{ $paslon->vice_class }}</div>
                                        </div>
                                    </div>

                                    @if ($paslon->motto)
                                        <p class="text-center mt-4 mb-3" style="color:#ff007a; font-weight:700; font-style:italic; font-size:15px;">
                                            &ldquo;{{ $paslon->motto }}&rdquo;
                                        </p>
                                    @endif

                                    <div style="border-top:1px solid #eef2f8; padding-top:18px;">
                                        <h6 style="color:#002691; font-weight:800;">Visi</h6>
                                        <p style="color:#c4005d; font-style:italic; font-size:14px;">
                                            {{ $paslon->vision ?: 'Visi belum dipublikasikan.' }}
                                        </p>

                                        <h6 style="color:#002691; font-weight:800;">Misi</h6>
                                        @if (!empty($paslon->mission))
                                            <ul style="padding-left:18px; color:#4b5c77; font-size:14px;">
                                                @foreach ($paslon->mission as $misi)
                                                    <li class="mb-1">{{ $misi }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <p class="text-muted" style="font-size:14px;">Misi belum dipublikasikan.</p>
                                        @endif

                                        @if (!empty($paslon->program_kerja))
                                            <details class="mt-3 p-3" style="background:#f5f8ff; border:1px solid #dce6f8; border-radius:10px;">
                                                <summary style="cursor:pointer; font-weight:700; color:#002691; font-size:14px;">Lihat Program Kerja Unggulan</summary>
                                                <ul class="mt-2 mb-0" style="padding-left:18px; color:#4b5c77; font-size:13.5px;">
                                                    @foreach ($paslon->program_kerja as $prog)
                                                        <li class="mb-1">{{ $prog }}</li>
                                                    @endforeach
                                                </ul>
                                            </details>
                                        @endif
                                    </div>
                                </div>

                                <div class="text-center mt-4">
                                    <a href="{{ route('bilik-suara') }}" class="btn">
                                        <i class="far fa-check-square mr-1"></i> Pilih di Bilik Suara
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @endif
    </div>
</section>
@endsection
