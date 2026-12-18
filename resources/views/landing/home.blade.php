@extends('landing.layouts.app')

@section('title', 'E-Voting OSIS — Pemilihan Kepengurusan OSIS 2026')

@push('styles')
<style>
    .ev-package-card {
        background: #ffffff;
        border: 2px solid #e6edf7;
        border-radius: 18px;
        padding: 36px 32px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        box-shadow: 0 12px 30px rgba(0, 38, 145, 0.06);
    }
    .ev-package-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 44px rgba(0, 38, 145, 0.12);
    }
    .ev-package-card--featured {
        border-color: #ff007a;
        box-shadow: 0 18px 42px rgba(255, 0, 122, 0.12);
    }
    .ev-package-badge {
        position: absolute;
        top: -14px;
        right: 24px;
        background: #ff007a;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        padding: 6px 14px;
        border-radius: 999px;
    }
    .ev-package-price {
        font-size: 38px;
        font-weight: 800;
        color: #002691;
        margin: 14px 0 6px;
        line-height: 1.1;
    }
    .ev-package-price small {
        font-size: 14px;
        font-weight: 500;
        color: #6b7b93;
    }
    .ev-quota-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin: 18px 0 22px;
    }
    .ev-quota-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #f1f5fe;
        color: #002691;
        font-size: 13px;
        font-weight: 700;
        padding: 8px 14px;
        border-radius: 10px;
    }
    .ev-feature-list {
        list-style: none;
        padding: 0;
        margin: 0 0 28px;
    }
    .ev-feature-list li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 11px;
        color: #41516b;
        font-size: 14px;
        line-height: 1.5;
    }
    .ev-feature-list li i {
        color: #ff007a;
        margin-top: 4px;
        flex-shrink: 0;
    }
    .ev-role-banner {
        background: #f5f8ff;
        border: 1px solid #dce6f8;
        border-radius: 16px;
        padding: 26px 28px;
        margin-top: 40px;
    }
</style>
@endpush

@section('content')
<!-- slider-area -->
<section id="parallax" class="slider-area slider-bg second-slider-bg d-flex align-items-center justify-content-center fix" style="background-image:url({{ asset('landing/img/header1_bg_img.jpg') }})">
    <div class="slider-shape ss-one layer" data-depth="0.10"><img src="{{ asset('landing/img/shape/slider_shape01.png') }}" alt="shape"></div>
    <div class="slider-shape ss-two layer" data-depth="0.30"><img src="{{ asset('landing/img/shape/slider_shape02.png') }}" alt="shape"></div>
    <div class="slider-shape ss-three layer" data-depth="0.40"><img src="{{ asset('landing/img/shape/slider_shape03.png') }}" alt="shape"></div>
    <div class="slider-shape ss-four layer" data-depth="0.60"><img src="{{ asset('landing/img/shape/slider_shape04.png') }}" alt="shape"></div>
    <div class="slider-shape ss-five layer" data-depth="0.20"><img src="{{ asset('landing/img/shape/slider_shape05.png') }}" alt="shape"></div>
    <div class="slider-shape ss-six layer" data-depth="0.15"><img src="{{ asset('landing/img/shape/slider_shape06.png') }}" alt="shape"></div>
    <div class="slider-shape ss-eight layer" data-depth="0.50"><img src="{{ asset('landing/img/paslonn2.png') }}" alt="shape"></div>
    <div class="slider-active">
        <div class="single-slider">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 col-md-10">
                        <div class="slider-content second-slider-content">
                            @if (Auth::check() && $activeElection)
                                {{-- KONDISI A: Panitia sudah login & memiliki paket pemilihan aktif --}}
                                <ul data-animation="fadeInUp animated" data-delay=".2s">
                                    <li><i class="fas fa-school"></i> {{ $activeElection->school_name }}</li>
                                    <li>
                                        <i class="far fa-clock"></i>
                                        @if ($activeElection->start_time && $activeElection->end_time)
                                            {{ $activeElection->start_time->translatedFormat('d M Y') }} &ndash; {{ $activeElection->end_time->translatedFormat('d M Y') }}
                                        @else
                                            Jadwal belum diatur
                                        @endif
                                    </li>
                                </ul>
                                <h2 data-animation="fadeInUp animated" data-delay=".4s">
                                    {{ $activeElection->title }}
                                    @if ($activeElection->period)
                                        <span>{{ $activeElection->period }}</span>
                                    @endif
                                </h2>

                                @if ($activeElection->end_time)
                                    <div countdown class="conterdown wow fadeInDown animated" data-animation="fadeInDown animated" data-delay=".2s" data-date="{{ $activeElection->end_time->format('M d Y H:i:s') }}">
                                        <div class="timer">
                                            <div class="timer-outer bdr1">
                                                <span class="days" data-days>00</span>
                                                <div class="smalltext">Days</div>
                                                <div class="value-bar"></div>
                                            </div>
                                            <div class="timer-outer bdr2">
                                                <span class="hours" data-hours>00</span>
                                                <div class="smalltext">Hours</div>
                                            </div>
                                            <div class="timer-outer bdr3">
                                                <span class="minutes" data-minutes>00</span>
                                                <div class="smalltext">Minutes</div>
                                            </div>
                                            <div class="timer-outer bdr4">
                                                <span class="seconds" data-seconds>00</span>
                                                <div class="smalltext">Seconds</div>
                                            </div>
                                            <p id="time-up"></p>
                                        </div>
                                    </div>
                                @endif

                                <div class="mt-4 d-flex flex-wrap" style="gap: 12px;">
                                    <a href="{{ route('panitia.paslon.index') }}" class="btn">
                                        <i class="fas fa-users-cog" aria-hidden="true"></i> Kelola Paslon &amp; Token
                                    </a>
                                    <a href="{{ route('panitia.jadwal.index') }}" class="btn" style="background: rgba(255,255,255,0.16); border: 1px solid rgba(255,255,255,0.45);">
                                        <i class="fas fa-calendar-alt" aria-hidden="true"></i> Edit Judul &amp; Jadwal
                                    </a>
                                </div>
                            @else
                                {{-- KONDISI B: Pengunjung umum / peserta / panitia belum punya paket aktif --}}
                                <ul data-animation="fadeInUp animated" data-delay=".2s">
                                    <li><i class="fas fa-shield-alt"></i> Platform E-Voting Sekolah &amp; Organisasi</li>
                                    <li><i class="fas fa-bolt"></i> Aman, Rahasia &amp; Real-Time</li>
                                </ul>
                                <h2 data-animation="fadeInUp animated" data-delay=".4s">
                                    Platform E-Voting Modern <span>&amp; Terpercaya</span>
                                </h2>
                                <p style="color: rgba(255,255,255,0.88); font-size: 16px; max-width: 600px; margin: 16px 0 28px; line-height: 1.7;">
                                    Selenggarakan pemilihan Ketua OSIS, BEM, atau organisasi sekolah tanpa kertas. Dilengkapi token 1x pakai, manajemen paslon mandiri, dan rekapitulasi suara langsung untuk panitia.
                                </p>

                                <div class="mt-4 d-flex flex-wrap" style="gap: 12px;">
                                    <a href="{{ route('voter.gate') }}" class="btn">
                                        <i class="fas fa-key" aria-hidden="true"></i> Masuk dengan Token Peserta
                                    </a>
                                    <a href="#paket-langganan" class="btn" style="background: rgba(255,255,255,0.16); border: 1px solid rgba(255,255,255,0.45);">
                                        <i class="fas fa-box-open" aria-hidden="true"></i> Pilih Paket Panitia
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- slider-area-end -->

@if (session('success') || session('info') || session('error'))
    <div class="container mt-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Berhasil!</strong> {{ session('success') }}
            </div>
        @endif
        @if (session('info'))
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                {{ session('info') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
            </div>
        @endif
    </div>
@endif

<!-- about-area (Tata Cara) -->
<section id="tata-cara" class="about-area about-p pt-120 pb-120 p-relative">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="feature-box wow fadeInDown animated" data-animation="fadeInDown animated" data-delay=".2s">
                    <div class="crl mb-30">
                        <img src="{{ asset('landing/img/icon_1.png') }}" alt="icon">
                        <span>1</span>
                    </div>
                    <h4>Panitia Pilih Paket &amp; Bayar QRIS</h4>
                </div>
                <div class="feature-box wow fadeInDown animated" data-animation="fadeInDown animated" data-delay=".2s">
                    <div class="crl mb-30">
                        <img src="{{ asset('landing/img/icon_2.png') }}" alt="icon">
                        <span>2</span>
                    </div>
                    <h4>Siswa Input Token 1x Pakai</h4>
                </div>
                <div class="feature-box wow fadeInDown animated" data-animation="fadeInDown animated" data-delay=".2s">
                    <div class="crl mb-30">
                        <img src="{{ asset('landing/img/icon_3.png') }}" alt="icon">
                        <span>3</span>
                    </div>
                    <h4>Baca Visi &amp; Pilih Paslon</h4>
                </div>
                <div class="feature-box wow fadeInDown animated" data-animation="fadeInDown animated" data-delay=".2s">
                    <div class="crl mb-30">
                        <img src="{{ asset('landing/img/icon_4.png') }}" alt="icon">
                        <span>4</span>
                    </div>
                    <h4>Suara Sah &amp; Token Terkunci</h4>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-content s-about-content pl-30">
                    <div class="about-title second-atitle">
                        <div class="text-outline wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">
                            <span>OSIS</span>
                        </div>
                        <span class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".3s">Tata Cara E-Voting</span>
                        <h2 class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".4s">Satu Token, Satu Suara Sah</h2>
                        <h5 class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".5s"><span></span>Halaman ini adalah pusat informasi sebelum masuk ke ruang pemilihan</h5>
                    </div>
                    <div class="wow fadeInDown animated" data-animation="fadeInUp animated" data-delay=".2s">
                        <p><strong>Untuk Peserta (Siswa):</strong> Tidak perlu membuat akun atau membayar. Cukup masukkan <strong>Kode Token 1x Pakai</strong> yang dibagikan Panitia untuk membuka Daftar Paslon dan Bilik Suara.</p>
                        <p><strong>Untuk Panitia OSIS:</strong> Pilih <strong>paket langganan</strong> yang tersedia di bawah, selesaikan pembayaran via <strong>E-Wallet (QRIS, DANA, ShopeePay, GoPay, OVO)</strong> atau <strong>Transfer Bank</strong> lalu upload bukti transfer untuk verifikasi Super Admin, lalu kelola paslon, token peserta, dan pantau hasil real-time eksklusif panitia.</p>
                        <a href="{{ route('voter.gate') }}" class="btn mt-20">
                            <i class="fas fa-key" aria-hidden="true"></i> Masukkan Token Peserta
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- about-area-end -->

<!-- pricing-area (Paket Langganan Panitia — Dinamis dari Panel Super Admin) -->
<section id="paket-langganan" class="team-area p-relative pt-120 pb-120 fix">
    <div class="section-t team-t paroller" data-paroller-factor="0.15" data-paroller-factor-lg="0.15" data-paroller-factor-md="0.15" data-paroller-factor-sm="0.15" data-paroller-type="foreground" data-paroller-direction="horizontal"><h2>Paket</h2></div>
    <div class="circal1 item-zoom-inout"></div>
    <div class="circal2 item-zoom-inout"></div>
    <div class="circal3 item-zoom-inout"></div>
    <div class="circal4 item-zoom-inout"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-7 col-lg-9">
                <div class="section-title text-center mb-60">
                    <span class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">Khusus Panitia Penyelenggara OSIS</span>
                    <h2 class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".4s">Pilih Paket Langganan E-Voting</h2>
                    <p class="mt-3" style="color:#5b6b84;">Pilih kapasitas pemilih dan pasangan calon sesuai kebutuhan sekolahmu. Mendukung pembayaran via <strong>E-Wallet (QRIS, DANA, ShopeePay, GoPay, OVO)</strong> &amp; <strong>Transfer Bank (BRI, Mandiri, BNI, BCA)</strong> dengan verifikasi bukti transfer.</p>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            @php
                $pkgColClass = $packages->count() >= 3 ? 'col-lg-4 col-md-6' : 'col-lg-5 col-md-6';
            @endphp
            @forelse ($packages as $pkg)
                @php
                    $isOwned = $userElection && $userElection->package_id === $pkg->id;
                    $isUpgradeTarget = $userElection && $pkg->price > ($userElection->package->price ?? 0);
                @endphp
                <div class="{{ $pkgColClass }} mb-4">
                    <div class="ev-package-card {{ $pkg->is_featured ? 'ev-package-card--featured' : '' }}">
                        @if ($pkg->is_featured)
                            <span class="ev-package-badge">Rekomendasi</span>
                        @endif

                        <div>
                            <h3 style="color:#002691; font-weight:800; font-size:24px; margin-bottom:6px;">{{ $pkg->name }}</h3>
                            <p style="color:#6b7b93; font-size:14px; margin-bottom:0;">{{ $pkg->tagline }}</p>

                            <div class="ev-package-price">
                                {{ $pkg->formattedPrice() }}
                                <small>/ 1 periode pemilihan</small>
                            </div>

                            <div class="ev-quota-pills">
                                <span class="ev-quota-pill">
                                    <i class="fas fa-users"></i> Maks. {{ $pkg->max_voters }} Pemilih
                                </span>
                                <span class="ev-quota-pill">
                                    <i class="fas fa-user-tie"></i> Maks. {{ $pkg->max_candidates }} Paslon
                                </span>
                            </div>

                            <ul class="ev-feature-list">
                                @foreach (($pkg->features ?? []) as $feat)
                                    <li>
                                        <i class="fas fa-check-circle"></i>
                                        <span>{{ $feat }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div>
                            @if ($isOwned)
                                <a href="{{ route('paket.show', $pkg->slug) }}" class="btn w-100 text-center" style="background:#198754;">
                                    <i class="fas fa-check-circle"></i> Paket Aktif Anda — Lihat Detail
                                </a>
                            @elseif ($isUpgradeTarget)
                                <a href="{{ route('paket.show', $pkg->slug) }}" class="btn w-100 text-center">
                                    <i class="fas fa-arrow-up"></i> Upgrade ke {{ $pkg->name }}
                                </a>
                            @else
                                <a href="{{ route('paket.show', $pkg->slug) }}" class="btn w-100 text-center">
                                    <i class="fas fa-wallet"></i> Pilih Paket &amp; Metode Bayar
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-lg-8 mb-4">
                    <div class="ev-package-card text-center py-5">
                        <h4 style="color:#002691; font-weight:800;">Belum Ada Paket Aktif</h4>
                        <p class="mb-0" style="color:#6b7b93;">Super Admin sedang menyiapkan pilihan paket langganan. Silakan cek kembali beberapa saat lagi.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="ev-role-banner d-flex flex-column flex-md-row align-items-md-center justify-content-between" style="gap:16px;">
                    <div>
                        <h5 style="color:#002691; font-weight:800; margin-bottom:4px;">Sudah punya Token dari Panitia OSIS?</h5>
                        <p class="mb-0" style="color:#5b6b84; font-size:14px;">Peserta / siswa tidak perlu membeli paket. Langsung masuk ke ruang pemilihan dengan kode token 1x pakai.</p>
                    </div>
                    <a href="{{ route('voter.gate') }}" class="btn text-nowrap" style="padding:14px 24px;">
                        <i class="fas fa-sign-in-alt"></i> Masuk Ruang Pemilihan
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- pricing-area-end -->

<!-- jadwal-area -->
<div id="jadwal"
     class="counter-area pt-120 pb-120"
     style="background-image: url('{{ asset('landing/img/counter_bg.jpg') }}'); background-size: cover;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-sm-6">
                <div class="about-title second-atitle">
                    <h2 class="wow fadeInUp animated"
                        data-animation="fadeInUp animated"
                        data-delay=".2s">
                        @if (Auth::check() && $activeElection)
                            Jadwal <span class="text-nowrap">{{ $activeElection->school_name }}</span>
                        @else
                            Alur &amp; Jadwal <span class="text-nowrap">Pemilihan</span>
                        @endif
                    </h2>
                </div>

                @if (Auth::check() && $activeElection && $activeElection->start_time && $activeElection->end_time)
                    <ul class="wow fadeInDown animated"
                        data-animation="fadeInDown animated"
                        data-delay=".2s">
                        <li>
                            <img src="{{ asset('landing/img/calendar.png') }}" alt="">
                            <span><strong>Pembukaan Voting:</strong> {{ $activeElection->start_time->translatedFormat('l, d F Y — H:i') }} WIB. Siswa mulai bisa masuk menggunakan token 1x pakai.</span>
                        </li>
                        <li>
                            <img src="{{ asset('landing/img/calendar.png') }}" alt="">
                            <span><strong>Masa Pemungutan Suara:</strong> Berlangsung selama {{ max(1, (int) $activeElection->start_time->diffInDays($activeElection->end_time) + 1) }} hari dengan pemantauan langsung khusus panitia.</span>
                        </li>
                        <li>
                            <img src="{{ asset('landing/img/calendar.png') }}" alt="">
                            <span><strong>Penutupan Voting:</strong> {{ $activeElection->end_time->translatedFormat('l, d F Y — H:i') }} WIB. Setelah jadwal berakhir, panitia dapat mengumumkan hasil resmi.</span>
                        </li>
                    </ul>
                    <div class="mt-4">
                        <a href="{{ route('panitia.jadwal.index') }}" class="btn" style="padding: 12px 22px;">
                            <i class="fas fa-edit mr-1"></i> Ubah Jadwal Pemilihan
                        </a>
                    </div>
                @else
                    <ul class="wow fadeInDown animated"
                        data-animation="fadeInDown animated"
                        data-delay=".2s">
                        <li>
                            <img src="{{ asset('landing/img/calendar.png') }}" alt="">
                            <span><strong>Tahap 1 — Aktivasi Paket.</strong> Panitia memilih paket, menyelesaikan pembayaran (E-Wallet / Transfer Bank), dan diverifikasi Super Admin.</span>
                        </li>
                        <li>
                            <img src="{{ asset('landing/img/calendar.png') }}" alt="">
                            <span><strong>Tahap 2 — Input Paslon &amp; Jadwal.</strong> Panitia memasukkan daftar pasangan calon, menentukan jadwal buka-tutup voting, dan membuat token peserta.</span>
                        </li>
                        <li>
                            <img src="{{ asset('landing/img/calendar.png') }}" alt="">
                            <span><strong>Tahap 3 — Pemungutan Suara.</strong> Peserta masuk lewat gerbang token 1x pakai dan memilih langsung di bilik suara digital.</span>
                        </li>
                        <li>
                            <img src="{{ asset('landing/img/calendar.png') }}" alt="">
                            <span><strong>Tahap 4 — Rekapitulasi Real-Time.</strong> Panitia memantau perolehan suara secara langsung dan mengumumkan hasil resmi.</span>
                        </li>
                    </ul>
                @endif
            </div>

            <div class="col-lg-6 col-sm-6" aria-hidden="true">
                @if (Auth::check() && $activeElection && $activeElection->start_time && $activeElection->end_time)
                    <div class="single-counter text-center mb-30 cr1">
                        <div class="counter p-relative">
                            <span class="count">{{ $activeElection->start_time->format('d') }}</span>
                        </div>
                        <p>Mulai ({{ $activeElection->start_time->translatedFormat('M Y') }})</p>
                    </div>

                    <div class="single-counter text-center mb-30 cr2">
                        <div class="counter p-relative">
                            <span class="count">{{ max(1, (int) $activeElection->start_time->diffInDays($activeElection->end_time) + 1) }}</span>
                        </div>
                        <p>Total Hari Voting</p>
                    </div>

                    <div class="single-counter text-center mb-30 cr3">
                        <div class="counter p-relative">
                            <span class="count">{{ $activeElection->end_time->format('d') }}</span>
                        </div>
                        <p>Selesai ({{ $activeElection->end_time->translatedFormat('M Y') }})</p>
                    </div>
                @else
                    <div class="single-counter text-center mb-30 cr1">
                        <div class="counter p-relative">
                            <span class="count">1</span>
                        </div>
                        <p>Pilih Paket &amp; Bayar</p>
                    </div>

                    <div class="single-counter text-center mb-30 cr2">
                        <div class="counter p-relative">
                            <span class="count">2</span>
                        </div>
                        <p>Atur Paslon &amp; Token</p>
                    </div>

                    <div class="single-counter text-center mb-30 cr3">
                        <div class="counter p-relative">
                            <span class="count">3</span>
                        </div>
                        <p>Voting &amp; Hasil Live</p>
                    </div>
                @endif

                <div class="cr4"></div>
                <div class="cr5"></div>
                <div class="cr6"></div>
            </div>
        </div>
    </div>
</div>
<!-- jadwal-area-end -->

<!-- hasil-teaser-area -->
<section id="hasil" class="pricing-area pt-113 pb-90 fix" aria-labelledby="judul-hasil">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10">
                <div class="section-title text-center mb-50">
                    <h2 id="judul-hasil" class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".4s">
                        Hasil Pemilihan OSIS
                    </h2>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-8 col-md-10">
                <div class="pricing-box text-center mb-30 wow fadeInDown animated" data-animation="fadeInDown animated" data-delay=".2s">
                    <div class="pricing-head">
                        <h4>
                            @auth
                                Pantau Hasil Real-Time (Khusus Panitia)
                            @else
                                Hasil Belum Diumumkan
                            @endauth
                        </h4>
                    </div>

                    <div class="pricing-body">
                        @auth
                            <p>Anda login sebagai <strong>{{ auth()->user()->name }}</strong>. Anda memiliki akses eksklusif untuk memantau perolehan suara sementara secara real-time.</p>
                            <a href="{{ route('hasil') }}" class="btn mt-20">Buka Hasil Real-Time</a>
                        @else
                            <p>Untuk menjaga kerahasiaan selama pemungutan suara, hasil pemilihan hanya dapat dilihat oleh <strong>Panitia</strong> yang login menggunakan Email &amp; Password.</p>
                            <div class="mt-20 d-flex justify-content-center flex-wrap" style="gap:10px;">
                                <a href="{{ route('hasil') }}" class="btn">Cek Status Hasil</a>
                                <a href="{{ route('panitia.login') }}" class="btn" style="background:#002691;">Login Panitia</a>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- hasil-teaser-area-end -->
@endsection
