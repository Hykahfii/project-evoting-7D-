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
    <div class="slider-shape ss-eight layer" data-depth="0.50"><img src="{{ asset('landing/img/man_header.png') }}" alt="shape"></div>
    <div class="slider-active">
        <div class="single-slider">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 col-md-10">
                        <div class="slider-content second-slider-content">
                            <ul data-animation="fadeInUp animated" data-delay=".2s">
                                <li><i class="fas fa-map-marker-alt"></i> {{ $activeElection->school_name ?? 'SMA Nusantara' }}</li>
                                <li><i class="far fa-clock"></i> 15 - 18 Desember 2026</li>
                            </ul>
                            <h2 data-animation="fadeInUp animated" data-delay=".4s">Pemilihan Kepengurusan OSIS <span>2026</span></h2>
                            <div countdown class="conterdown wow fadeInDown animated" data-animation="fadeInDown animated" data-delay=".2s" data-date="Dec 18 2026 23:59:59">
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

                            <div class="mt-4 d-flex flex-wrap" style="gap: 12px;">
                                <a href="{{ route('voter.gate') }}" class="btn">
                                    <i class="fas fa-key" aria-hidden="true"></i> Masuk dengan Token Peserta
                                </a>
                                <a href="#paket-langganan" class="btn" style="background: rgba(255,255,255,0.16); border: 1px solid rgba(255,255,255,0.45);">
                                    <i class="fas fa-box-open" aria-hidden="true"></i> Pilih Paket Panitia
                                </a>
                            </div>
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
                        <p><strong>Untuk Panitia OSIS:</strong> Pilih <strong>Paket A</strong> atau <strong>Paket B</strong> di bawah, selesaikan pembayaran <strong>QRIS</strong>, dan langsung buka fitur pengelolaan paslon, token peserta, serta pantauan hasil real-time eksklusif panitia.</p>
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

<!-- pricing-area (Paket Langganan Panitia: Paket A & Paket B) -->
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
                    <p class="mt-3" style="color:#5b6b84;">Pilih kapasitas pemilih dan pasangan calon sesuai kebutuhan sekolahmu. Pembayaran praktis via <strong>QRIS</strong> untuk langsung membuka ruang pemilihan.</p>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            @foreach ($packages as $pkg)
                @php
                    $isOwned = $userElection && $userElection->package_id === $pkg->id;
                    $isUpgradeTarget = $userElection && $pkg->price > ($userElection->package->price ?? 0);
                @endphp
                <div class="col-lg-5 col-md-6 mb-4">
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
                                    <i class="fas fa-qrcode"></i> Pilih Paket &amp; Bayar QRIS
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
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
        <div class="row">
            <div class="col-lg-6 col-sm-6">
                <div class="about-title second-atitle">
                    <h2 class="wow fadeInUp animated"
                        data-animation="fadeInUp animated"
                        data-delay=".2s">
                        Jadwal <span class="text-nowrap">Pemilihan OSIS</span>
                    </h2>
                </div>

                <ul class="wow fadeInDown animated"
                    data-animation="fadeInDown animated"
                    data-delay=".2s">
                    <li>
                        <img src="{{ asset('landing/img/calendar.png') }}" alt="">
                        <span><strong>15 Desember — Pembukaan Voting.</strong> Siswa mulai bisa masuk dengan token 1x pakai dan memilih satu pasangan calon.</span>
                    </li>
                    <li>
                        <img src="{{ asset('landing/img/calendar.png') }}" alt="">
                        <span><strong>16 Desember — Hari Kedua.</strong> Siswa yang belum menggunakan token masih bisa memberikan suara.</span>
                    </li>
                    <li>
                        <img src="{{ asset('landing/img/calendar.png') }}" alt="">
                        <span><strong>17 Desember — Hari Ketiga.</strong> Pemungutan suara berlanjut dengan pemantauan langsung oleh panitia.</span>
                    </li>
                    <li>
                        <img src="{{ asset('landing/img/calendar.png') }}" alt="">
                        <span><strong>18 Desember — Penutupan Voting.</strong> Hari terakhir mengirim suara sebelum hasil resmi diumumkan panitia.</span>
                    </li>
                </ul>
            </div>

            <div class="col-lg-6 col-sm-6" aria-hidden="true">
                <div class="single-counter text-center mb-30 cr1">
                    <div class="counter p-relative">
                        <span class="count">15</span>
                    </div>
                    <p>Voting Dibuka</p>
                </div>

                <div class="single-counter text-center mb-30 cr2">
                    <div class="counter p-relative">
                        <span class="count">16</span>
                    </div>
                    <p>Voting Berlanjut 16–17 Des</p>
                </div>

                <div class="single-counter text-center mb-30 cr3">
                    <div class="counter p-relative">
                        <span class="count">18</span>
                    </div>
                    <p>Voting Ditutup</p>
                </div>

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
