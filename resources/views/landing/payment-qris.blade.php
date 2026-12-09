@extends('landing.layouts.app')

@section('title', 'Pembayaran QRIS — ' . $transaction->invoice_code)

@push('styles')
<style>
    .ev-subpage-hero {
        background: linear-gradient(135deg, #002691 0%, #3a1c71 60%, #ff007a 100%);
        padding: 150px 0 60px;
        color: #fff;
    }
    .ev-qris-card {
        background: #fff;
        border: 1px solid #e3ebf6;
        border-radius: 18px;
        padding: 32px;
        box-shadow: 0 14px 36px rgba(0, 38, 145, 0.08);
    }
    .ev-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 700;
    }
    .ev-status-pending { background: #fff3cd; color: #856404; }
    .ev-status-paid { background: #d1e7dd; color: #0f5132; }
    .ev-token-box {
        background: #002691;
        color: #fff;
        border-radius: 14px;
        padding: 20px 24px;
        text-align: center;
    }
    .ev-token-box code {
        display: inline-block;
        margin-top: 8px;
        background: rgba(255,255,255,0.16);
        color: #fff;
        font-size: 24px;
        font-weight: 800;
        letter-spacing: .12em;
        padding: 8px 20px;
        border-radius: 10px;
    }
</style>
@endpush

@section('content')
<section class="ev-subpage-hero">
    <div class="container">
        <h1 style="color:#fff; font-weight:800;">Pembayaran Paket via QRIS</h1>
        <p style="color:rgba(255,255,255,0.88); margin-bottom:0;">Invoice <strong>{{ $transaction->invoice_code }}</strong> • {{ $transaction->package->name }}</p>
    </div>
</section>

<section class="pt-60 pb-90" style="background:#f7f9fc;">
    <div class="container">
        @if (session('success'))
            <div class="alert alert-success mb-4"><strong>Berhasil!</strong> {{ session('success') }}</div>
        @endif
        @if (session('info'))
            <div class="alert alert-info mb-4">{{ session('info') }}</div>
        @endif

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="ev-qris-card">
                    <div class="row align-items-center">
                        <div class="col-md-5 text-center mb-4 mb-md-0">
                            <img src="{{ asset('landing/img/qris-evoting.png') }}"
                                 alt="Kode QRIS E-Voting OSIS"
                                 style="max-width: 100%; width: 320px; border-radius: 14px; box-shadow: 0 10px 26px rgba(20,47,85,0.12);">
                        </div>

                        <div class="col-md-7">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span style="font-weight:700; color:#6b7b93;">Status Transaksi</span>
                                @if ($transaction->isPaid())
                                    <span class="ev-status-pill ev-status-paid"><i class="fas fa-check-circle"></i> Lunas &amp; Paket Aktif</span>
                                @else
                                    <span class="ev-status-pill ev-status-pending"><i class="fas fa-clock"></i> Menunggu Pembayaran</span>
                                @endif
                            </div>

                            <table class="table table-sm mb-4" style="font-size:14px;">
                                <tr>
                                    <td class="text-muted">Kode Invoice</td>
                                    <td class="text-right font-weight-bold">{{ $transaction->invoice_code }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Paket Dipilih</td>
                                    <td class="text-right font-weight-bold">{{ $transaction->package->name }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Kuota Terbuka</td>
                                    <td class="text-right font-weight-bold">{{ $transaction->package->max_voters }} Pemilih &bull; {{ $transaction->package->max_candidates }} Paslon</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Sekolah / Kegiatan</td>
                                    <td class="text-right">{{ $transaction->school_name }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Metode</td>
                                    <td class="text-right font-weight-bold">{{ $transaction->payment_method }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Total Pembayaran</td>
                                    <td class="text-right" style="font-size:20px; font-weight:800; color:#ff007a;">{{ $transaction->formattedAmount() }}</td>
                                </tr>
                            </table>

                            @if (!$transaction->isPaid())
                                <form action="{{ route('payment.confirm', $transaction->invoice_code) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn w-100 text-center">
                                        <i class="fas fa-check-circle mr-1"></i> Konfirmasi Pembayaran QRIS (Simulasi Bayar)
                                    </button>
                                </form>
                                <p class="text-muted mt-3 mb-0" style="font-size:12px;">
                                    * Untuk keperluan demo &amp; presentasi, klik tombol di atas setelah scan QRIS untuk langsung menandai transaksi <strong>Lunas</strong> dan membuka fitur paket.
                                </p>
                            @else
                                @if ($election)
                                    <div class="ev-token-box mb-4">
                                        <div style="font-size:13px; opacity:.88;">Token Panitia Anda (Dapat Dipakai Berkali-kali):</div>
                                        <code>{{ $election->panitia_token }}</code>
                                    </div>
                                @endif

                                <div class="d-flex flex-wrap" style="gap:10px;">
                                    <a href="{{ route('hasil') }}" class="btn">
                                        <i class="fas fa-chart-bar mr-1"></i> Lihat Hasil Real-Time
                                    </a>
                                    <a href="{{ route('kandidat') }}" class="btn" style="background:#002691;">
                                        <i class="fas fa-users mr-1"></i> Buka Ruang Pemilihan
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
@endsection
