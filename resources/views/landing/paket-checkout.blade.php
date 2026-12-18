@extends('landing.layouts.app')

@section('title', $package->name . ' — Detail Paket & Pilih Pembayaran')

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
    .ev-pay-tabs {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 14px;
    }
    .ev-pay-tab {
        border: 2px solid #dce6f8;
        background: #f8fafd;
        color: #142f55;
        border-radius: 12px;
        padding: 12px 14px;
        text-align: left;
        cursor: pointer;
        transition: all .2s ease;
    }
    .ev-pay-tab.active {
        border-color: #002691;
        background: #eef3ff;
        box-shadow: 0 6px 16px rgba(0, 38, 145, 0.09);
    }
    .ev-pay-tab strong {
        display: block;
        font-size: 14px;
        color: #002691;
    }
    .ev-pay-tab small {
        display: block;
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
    }
    .ev-channel-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }
    .ev-channel-option {
        position: relative;
        margin: 0;
        cursor: pointer;
    }
    .ev-channel-option input[type="radio"] {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }
    .ev-channel-card {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 14px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        background: #fff;
        transition: all .18s ease;
        height: 100%;
    }
    .ev-channel-option input[type="radio"]:checked + .ev-channel-card {
        border-color: #ff007a;
        background: #fff5fa;
        box-shadow: 0 6px 16px rgba(255, 0, 122, 0.12);
    }
    .ev-channel-dot {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 800;
        font-size: 11px;
        flex-shrink: 0;
        letter-spacing: .02em;
    }
    .ev-channel-meta strong {
        display: block;
        font-size: 13.5px;
        color: #142f55;
        line-height: 1.2;
    }
    .ev-channel-meta small {
        display: block;
        font-size: 11px;
        color: #6b7b93;
        margin-top: 2px;
    }
    @media (max-width: 575px) {
        .ev-pay-tabs,
        .ev-channel-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
@php
    $selectedChannel = old('payment_channel', 'qris');
    $selectedInfo = \App\Models\Transaction::findChannel($selectedChannel);
    $initialGroup = $selectedInfo['category'] ?? 'ewallet';
@endphp

<section class="ev-subpage-hero">
    <div class="container">
        <span style="display:inline-block; background:rgba(255,255,255,0.18); padding:6px 14px; border-radius:999px; font-size:12px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; margin-bottom:12px;">
            {{ $isUpgrade ? 'Upgrade Paket Langganan' : 'Detail Paket & Checkout Pembayaran' }}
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
            <div class="col-lg-5 mb-4">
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

            <!-- Kanan: Form Konfirmasi & Pilih Metode Pembayaran -->
            <div class="col-lg-7 mb-4">
                <div class="ev-card-box">
                    <h4 style="color:#002691; font-weight:800;" class="mb-2">
                        {{ $isUpgrade ? 'Formulir Upgrade Paket' : 'Formulir Aktivasi Paket' }}
                    </h4>
                    <p style="color:#5b6b84; font-size:14px;" class="mb-4">
                        Pilih metode pembayaran (<strong>E-Wallet</strong> atau <strong>Transfer Bank</strong>), unggah bukti transfer di halaman berikutnya, lalu tunggu verifikasi <strong>Lunas</strong> oleh Super Admin agar paket <strong>{{ $package->name }}</strong> langsung aktif.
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
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Contoh: panitia@gmail.com" required>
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

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label style="font-size:14px; font-weight:700; color:#142f55;">Nama Sekolah / Instansi</label>
                                    <input type="text" name="school_name" class="form-control" value="{{ old('school_name', $userElection->school_name ?? auth()->user()->school_name ?? '') }}" placeholder="Contoh: SMA Nusantara" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label style="font-size:14px; font-weight:700; color:#142f55;">Judul Kegiatan Pemilihan</label>
                                    <input type="text" name="election_title" class="form-control" value="{{ old('election_title', $userElection->title ?? 'Pemilihan Ketua & Wakil Ketua OSIS 2026') }}" required>
                                </div>
                            </div>
                        </div>

                        <!-- PILIH METODE PEMBAYARAN -->
                        <div class="mb-4">
                            <label style="font-size:14px; font-weight:700; color:#142f55; display:block; margin-bottom:10px;">
                                Pilih Metode Pembayaran
                            </label>

                            <div class="ev-pay-tabs" role="tablist">
                                <button type="button"
                                        class="ev-pay-tab {{ $initialGroup === 'ewallet' ? 'active' : '' }}"
                                        data-pay-tab="ewallet">
                                    <strong><i class="fas fa-wallet mr-1"></i> E-Wallet</strong>
                                    <small>QRIS, DANA, ShopeePay, GoPay, OVO</small>
                                </button>
                                <button type="button"
                                        class="ev-pay-tab {{ $initialGroup === 'bank_transfer' ? 'active' : '' }}"
                                        data-pay-tab="bank_transfer">
                                    <strong><i class="fas fa-university mr-1"></i> Transfer Bank</strong>
                                    <small>BRI, Mandiri, BNI, BCA</small>
                                </button>
                            </div>

                            @foreach ($paymentGroups as $groupKey => $group)
                                <div class="ev-pay-pane" data-pay-pane="{{ $groupKey }}" {{ $initialGroup !== $groupKey ? 'hidden' : '' }}>
                                    <div class="ev-channel-grid">
                                        @foreach ($group['channels'] as $chKey => $ch)
                                            <label class="ev-channel-option">
                                                <input type="radio"
                                                       name="payment_channel"
                                                       value="{{ $chKey }}"
                                                       data-display="{{ $ch['display'] }}"
                                                       {{ $selectedChannel === $chKey ? 'checked' : '' }}
                                                       required>
                                                <span class="ev-channel-card">
                                                    <span class="ev-channel-dot" style="background:{{ $ch['accent'] }};">
                                                        @if ($chKey === 'qris')
                                                            <i class="fas fa-qrcode"></i>
                                                        @elseif ($groupKey === 'bank_transfer')
                                                            {{ strtoupper($ch['short']) }}
                                                        @else
                                                            {{ strtoupper(substr($ch['short'], 0, 2)) }}
                                                        @endif
                                                    </span>
                                                    <span class="ev-channel-meta">
                                                        <strong>{{ $ch['name'] }}</strong>
                                                        <small>{{ $ch['badge'] }}</small>
                                                    </span>
                                                </span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="d-flex justify-content-between align-items-center p-3 mb-4" style="background:#f8fafd; border-radius:12px; border:1px dashed #c8d6eb;">
                            <div>
                                <span style="font-size:12px; color:#6b7b93; display:block;">Metode Dipilih</span>
                                <strong id="selected-method-label" style="color:#002691;">
                                    <i class="fas fa-check-circle mr-1" style="color:#ff007a;"></i> {{ $selectedInfo['display'] }}
                                </strong>
                            </div>
                            <div class="text-right">
                                <span style="font-size:12px; color:#6b7b93; display:block;">Total Bayar</span>
                                <strong style="font-size:20px; color:#ff007a;">{{ $package->formattedPrice() }}</strong>
                            </div>
                        </div>

                        <button type="submit" class="btn w-100 text-center">
                            <i class="fas fa-arrow-right mr-1"></i> Lanjut ke Instruksi Pembayaran &amp; Upload Bukti
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('[data-pay-tab]');
    const panes = document.querySelectorAll('[data-pay-pane]');
    const radios = document.querySelectorAll('input[name="payment_channel"]');
    const labelEl = document.getElementById('selected-method-label');

    function updateSummary(radio) {
        if (!radio || !labelEl) return;
        const text = radio.getAttribute('data-display') || radio.value;
        labelEl.innerHTML = '<i class="fas fa-check-circle mr-1" style="color:#ff007a;"></i> ' + text;
    }

    tabs.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const target = btn.getAttribute('data-pay-tab');
            tabs.forEach(function (t) {
                t.classList.toggle('active', t === btn);
            });
            panes.forEach(function (pane) {
                const match = pane.getAttribute('data-pay-pane') === target;
                pane.hidden = !match;
                if (match) {
                    const checkedInside = pane.querySelector('input[name="payment_channel"]:checked');
                    if (!checkedInside) {
                        const firstRadio = pane.querySelector('input[name="payment_channel"]');
                        if (firstRadio) {
                            firstRadio.checked = true;
                            updateSummary(firstRadio);
                        }
                    }
                }
            });
        });
    });

    radios.forEach(function (r) {
        r.addEventListener('change', function () {
            updateSummary(r);
        });
    });
});
</script>
@endpush
