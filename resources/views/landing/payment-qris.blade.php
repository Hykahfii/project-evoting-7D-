@extends('landing.layouts.app')

@section('title', 'Pembayaran ' . ($channelInfo['name'] ?? 'Paket') . ' — ' . $transaction->invoice_code)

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
    .ev-status-uploaded { background: #cfe2ff; color: #084298; }
    .ev-status-paid { background: #d1e7dd; color: #0f5132; }
    .ev-status-cancelled { background: #f8d7da; color: #842029; }
    .ev-transfer-box {
        background: linear-gradient(145deg, #f8faff 0%, #eef3ff 100%);
        border: 1px solid #d5e2fb;
        border-radius: 16px;
        padding: 24px;
    }
    .ev-account-number {
        background: #fff;
        border: 1px dashed #b7cae8;
        border-radius: 12px;
        padding: 14px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .ev-account-number code {
        font-size: 20px;
        font-weight: 800;
        color: #002691;
        letter-spacing: .04em;
        background: transparent;
        padding: 0;
    }
    .ev-copy-btn {
        border: none;
        background: #002691;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        padding: 7px 12px;
        border-radius: 8px;
        cursor: pointer;
        white-space: nowrap;
    }
    .ev-copy-btn:hover { background: #ff007a; }
    .ev-upload-box {
        background: #f8fafd;
        border: 1px solid #dce6f8;
        border-radius: 14px;
        padding: 20px;
    }
    .ev-proof-preview {
        max-width: 100%;
        max-height: 280px;
        border-radius: 12px;
        border: 1px solid #dce6f8;
        box-shadow: 0 6px 18px rgba(0, 38, 145, 0.08);
        object-fit: contain;
        background: #fff;
    }
    .ev-wait-box {
        background: #eef5ff;
        border: 1px solid #bdd7ff;
        color: #0b3d91;
        border-radius: 14px;
        padding: 16px 18px;
        font-size: 13.5px;
    }
    .ev-cancel-box {
        background: #fdf2f2;
        border: 1px solid #f5c2c7;
        color: #842029;
        border-radius: 14px;
        padding: 18px 20px;
        font-size: 14px;
    }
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
    .ev-steps-list {
        padding-left: 18px;
        margin: 12px 0 0;
        font-size: 13px;
        color: #4b5d77;
    }
    .ev-steps-list li { margin-bottom: 6px; }
</style>
@endpush

@section('content')
@php
    $isSuperAdmin = auth()->check() && auth()->user()->isSuperAdmin();
    $isCancelled = $transaction->status === 'cancelled';
    $hasProof = $transaction->hasProof();
    $isQris = ($channelInfo['type'] ?? 'qris') === 'qris';
@endphp
<section class="ev-subpage-hero">
    <div class="container">
        <h1 style="color:#fff; font-weight:800;">Pembayaran via {{ $channelInfo['display'] ?? $transaction->payment_method }}</h1>
        <p style="color:rgba(255,255,255,0.88); margin-bottom:0;">
            Invoice <strong>{{ $transaction->invoice_code }}</strong> &bull; {{ $transaction->package->name ?? 'Paket E-Voting' }}
        </p>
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
        @if (session('error'))
            <div class="alert alert-danger mb-4">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <strong>Gagal mengunggah bukti:</strong>
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="ev-qris-card">
                    <div class="row align-items-start">
                        <!-- KIRI: INSTRUKSI PEMBAYARAN (QRIS / E-WALLET / TRANSFER BANK) -->
                        <div class="col-lg-5 mb-4 mb-lg-0">
                            @if ($isQris)
                                <div class="text-center">
                                    <span style="display:inline-block; background:#ff007a; color:#fff; font-size:12px; font-weight:700; padding:4px 12px; border-radius:999px; margin-bottom:14px;">
                                        E-Wallet &bull; QRIS
                                    </span>
                                    <div>
                                        <img src="{{ asset('landing/img/qris-evoting.png') }}"
                                             alt="Kode QRIS E-Voting OSIS"
                                             style="max-width: 100%; width: 300px; border-radius: 14px; box-shadow: 0 10px 26px rgba(20,47,85,0.12); {{ $isCancelled ? 'opacity:.45; filter:grayscale(100%);' : '' }}">
                                    </div>
                                    <p class="text-muted mt-3 mb-0" style="font-size:12.5px;">
                                        Scan menggunakan DANA, ShopeePay, GoPay, OVO, atau Mobile Banking.
                                    </p>
                                </div>
                            @else
                                <div class="ev-transfer-box" style="{{ $isCancelled ? 'opacity:.55;' : '' }}">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <span style="display:inline-block; background:{{ $channelInfo['accent'] ?? '#002691' }}; color:#fff; font-size:12px; font-weight:700; padding:5px 12px; border-radius:999px;">
                                            {{ $channelInfo['category_label'] ?? 'Transfer' }} &bull; {{ $channelInfo['name'] }}
                                        </span>
                                        <small style="color:#6b7b93; font-weight:600;">{{ $channelInfo['badge'] ?? '' }}</small>
                                    </div>

                                    <div class="mb-3">
                                        <small style="color:#6b7b93; display:block; margin-bottom:5px;">
                                            {{ ($channelInfo['type'] ?? '') === 'bank' ? 'Nomor Rekening Tujuan' : 'Nomor ' . $channelInfo['name'] . ' Tujuan' }}
                                        </small>
                                        <div class="ev-account-number">
                                            <code id="target-account-no">{{ $channelInfo['account_number'] }}</code>
                                            <button type="button" class="ev-copy-btn" data-copy="{{ preg_replace('/[^0-9]/', '', $channelInfo['account_number'] ?? '') }}">
                                                <i class="fas fa-copy mr-1"></i> Salin
                                            </button>
                                        </div>
                                        <small style="color:#142f55; display:block; margin-top:6px;">
                                            Atas Nama: <strong>{{ $channelInfo['account_name'] }}</strong>
                                        </small>
                                    </div>

                                    <div>
                                        <small style="color:#6b7b93; display:block; margin-bottom:5px;">Nominal Transfer Pas</small>
                                        <div class="ev-account-number">
                                            <code style="color:#ff007a;">{{ $transaction->formattedAmount() }}</code>
                                            <button type="button" class="ev-copy-btn" data-copy="{{ $transaction->amount }}">
                                                <i class="fas fa-copy mr-1"></i> Salin
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if (!empty($channelInfo['instructions']) && !$transaction->isPaid() && !$isCancelled)
                                <div class="mt-4 p-3" style="background:#f8fafd; border-radius:12px; border:1px solid #e6edf7;">
                                    <strong style="font-size:13px; color:#002691;">
                                        <i class="fas fa-list-ol mr-1"></i> Cara Pembayaran:
                                    </strong>
                                    <ol class="ev-steps-list">
                                        @foreach ($channelInfo['instructions'] as $step)
                                            <li>{{ $step }}</li>
                                        @endforeach
                                    </ol>
                                </div>
                            @endif

                            @if ($hasProof)
                                <div class="mt-4 p-3 text-center" style="background:#f8fafd; border-radius:14px; border:1px solid #dce6f8;">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <strong style="font-size:13px; color:#002691;">
                                            <i class="fas fa-receipt mr-1"></i> Bukti Transfer Terunggah
                                        </strong>
                                        <a href="{{ $transaction->proofUrl() }}" target="_blank" style="font-size:12px; color:#ff007a; font-weight:700;">
                                            Buka Ukuran Penuh &nearr;
                                        </a>
                                    </div>
                                    <a href="{{ $transaction->proofUrl() }}" target="_blank">
                                        <img src="{{ $transaction->proofUrl() }}" alt="Bukti Pembayaran {{ $transaction->invoice_code }}" class="ev-proof-preview">
                                    </a>
                                    <div class="text-muted mt-2" style="font-size:12px;">
                                        @if ($transaction->sender_name)
                                            Pengirim: <strong>{{ $transaction->sender_name }}</strong> &bull;
                                        @endif
                                        Diunggah {{ $transaction->proof_uploaded_at ? $transaction->proof_uploaded_at->format('d M Y, H:i') . ' WIB' : '-' }}
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- KANAN: RINGKASAN INVOICE, FORM UPLOAD BUKTI & AKSI -->
                        <div class="col-lg-7">
                            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap:8px;">
                                <span style="font-weight:700; color:#6b7b93;">Status Transaksi</span>
                                @if ($transaction->isPaid())
                                    <span class="ev-status-pill ev-status-paid"><i class="fas fa-check-circle"></i> Lunas &amp; Paket Aktif</span>
                                @elseif ($isCancelled)
                                    <span class="ev-status-pill ev-status-cancelled"><i class="fas fa-times-circle"></i> Dibatalkan</span>
                                @elseif ($hasProof)
                                    <span class="ev-status-pill ev-status-uploaded"><i class="fas fa-hourglass-half"></i> Bukti Terkirim &mdash; Menunggu Verifikasi</span>
                                @else
                                    <span class="ev-status-pill ev-status-pending"><i class="fas fa-clock"></i> Menunggu Pembayaran &amp; Bukti</span>
                                @endif
                            </div>

                            <table class="table table-sm mb-4" style="font-size:14px;">
                                <tr>
                                    <td class="text-muted">Kode Invoice</td>
                                    <td class="text-right font-weight-bold">{{ $transaction->invoice_code }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Paket Dipilih</td>
                                    <td class="text-right font-weight-bold">{{ $transaction->package->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Kuota Terbuka</td>
                                    <td class="text-right font-weight-bold">
                                        {{ $transaction->package->max_voters ?? 0 }} Pemilih &bull; {{ $transaction->package->max_candidates ?? 0 }} Paslon
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Sekolah / Kegiatan</td>
                                    <td class="text-right">{{ $transaction->school_name }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Metode Pembayaran</td>
                                    <td class="text-right font-weight-bold">{{ $transaction->payment_method }}</td>
                                </tr>
                                @if ($transaction->sender_name)
                                    <tr>
                                        <td class="text-muted">Nama Pengirim</td>
                                        <td class="text-right font-weight-bold">{{ $transaction->sender_name }}</td>
                                    </tr>
                                @endif
                                <tr>
                                    <td class="text-muted">Total Pembayaran</td>
                                    <td class="text-right" style="font-size:20px; font-weight:800; color:#ff007a;">{{ $transaction->formattedAmount() }}</td>
                                </tr>
                                @if ($transaction->isPaid() && $transaction->paid_at)
                                    <tr>
                                        <td class="text-muted">Waktu Verifikasi</td>
                                        <td class="text-right">{{ $transaction->paid_at->format('d M Y, H:i') }} WIB</td>
                                    </tr>
                                @endif
                            </table>

                            @if ($transaction->isPaid())
                                @if ($election)
                                    <div class="ev-token-box mb-4">
                                        <div style="font-size:13px; opacity:.88;">Token Panitia (Dapat Dipakai Berkali-kali):</div>
                                        <code>{{ $election->panitia_token }}</code>
                                    </div>
                                @endif

                                <div class="d-flex flex-wrap" style="gap:10px;">
                                    @if ($isSuperAdmin)
                                        <a href="{{ route('admin.transaksi.index') }}" class="btn">
                                            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Verifikasi Pembayaran
                                        </a>
                                        <a href="{{ route('AdminDashboard') }}" class="btn" style="background:#002691;">
                                            <i class="fas fa-tachometer-alt mr-1"></i> Dashboard Admin
                                        </a>
                                    @else
                                        <a href="{{ route('panitia.paslon.index') }}" class="btn">
                                            <i class="fas fa-user-plus mr-1"></i> Masukkan Paslon &amp; Token
                                        </a>
                                        <a href="{{ route('hasil') }}" class="btn" style="background:#002691;">
                                            <i class="fas fa-chart-bar mr-1"></i> Lihat Hasil Real-Time
                                        </a>
                                    @endif
                                </div>
                            @elseif ($isCancelled)
                                <div class="ev-cancel-box mb-4">
                                    <strong><i class="fas fa-ban mr-1"></i> Transaksi Dibatalkan.</strong>
                                    <p class="mb-0 mt-1">
                                        {{ $transaction->notes ?: 'Invoice ini telah dibatalkan oleh Super Admin. Silakan buat pesanan baru jika ingin mengaktifkan paket.' }}
                                    </p>
                                </div>
                                <div class="d-flex flex-wrap" style="gap:10px;">
                                    <a href="{{ route('Home') }}#paket-langganan" class="btn">
                                        <i class="fas fa-box-open mr-1"></i> Pilih Paket Lain
                                    </a>
                                    @if ($isSuperAdmin)
                                        <a href="{{ route('admin.transaksi.index') }}" class="btn" style="background:#002691;">
                                            <i class="fas fa-arrow-left mr-1"></i> Daftar Transaksi
                                        </a>
                                    @endif
                                </div>
                            @elseif ($isSuperAdmin)
                                @if (!$hasProof)
                                    <div class="alert alert-warning mb-3" style="font-size:13.5px;">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>
                                        Panitia belum mengunggah foto bukti transfer untuk invoice ini. Pastikan mutasi masuk sudah sesuai sebelum memverifikasi.
                                    </div>
                                @else
                                    <div class="alert alert-info mb-3" style="font-size:13.5px;">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Panitia sudah mengunggah bukti transfer (lihat foto di sebelah kiri). Jika nominal sudah cocok, klik tombol verifikasi di bawah.
                                    </div>
                                @endif

                                <form action="{{ route('payment.confirm', $transaction->invoice_code) }}" method="POST"
                                      onsubmit="return confirm('Verifikasi invoice {{ $transaction->invoice_code }} sebagai LUNAS dan aktifkan paket?');">
                                    @csrf
                                    <button type="submit" class="btn w-100 text-center">
                                        <i class="fas fa-check-circle mr-1"></i> Verifikasi Pembayaran (Tandai Lunas)
                                    </button>
                                </form>
                                <div class="mt-3">
                                    <a href="{{ route('admin.transaksi.index') }}" style="font-size:13px; color:#002691; font-weight:700;">
                                        &larr; Kembali ke Halaman Verifikasi Pembayaran Admin
                                    </a>
                                </div>
                            @else
                                @if ($hasProof)
                                    <div class="ev-wait-box mb-3">
                                        <strong><i class="fas fa-check-circle mr-1"></i> Bukti Pembayaran Sudah Diterima!</strong>
                                        <p class="mb-0 mt-1">
                                            Super Admin akan memeriksa bukti transfer Anda. Begitu diverifikasi <strong>Lunas</strong>, menu <strong>Masukkan Paslon</strong> dan Token Peserta otomatis aktif. Jika salah mengunggah foto, Anda masih bisa menggantinya di bawah.
                                        </p>
                                    </div>
                                @endif

                                <div class="ev-upload-box mb-3">
                                    <h5 style="color:#002691; font-weight:800; font-size:16px; margin-bottom:6px;">
                                        <i class="fas fa-cloud-upload-alt mr-1" style="color:#ff007a;"></i>
                                        {{ $hasProof ? 'Ganti Foto Bukti Transfer' : 'Upload Bukti Pembayaran' }}
                                    </h5>
                                    <p style="font-size:13px; color:#5b6b84; margin-bottom:14px;">
                                        Unggah screenshot / foto struk transfer (JPG, PNG, atau WEBP, maks. 3 MB).
                                    </p>

                                    <form action="{{ route('payment.proof.upload', $transaction->invoice_code) }}" method="POST" enctype="multipart/form-data">
                                        @csrf

                                        <div class="form-group mb-3">
                                            <label style="font-size:13px; font-weight:700; color:#142f55;">Nama Pengirim / Pemilik Akun (Opsional)</label>
                                            <input type="text"
                                                   name="sender_name"
                                                   class="form-control"
                                                   value="{{ old('sender_name', $transaction->sender_name ?? auth()->user()->name) }}"
                                                   placeholder="Contoh: Ahmad Fauzi (DANA / BRI)">
                                        </div>

                                        <div class="form-group mb-3">
                                            <label style="font-size:13px; font-weight:700; color:#142f55;">Foto / Screenshot Bukti Transfer <span class="text-danger">*</span></label>
                                            <input type="file"
                                                   id="payment_proof_input"
                                                   name="payment_proof"
                                                   class="form-control-file"
                                                   accept=".jpg,.jpeg,.png,.webp,image/*"
                                                   required>
                                            <div id="proof-live-preview-wrap" class="mt-3" hidden>
                                                <small class="text-muted d-block mb-1">Pratinjau foto yang akan diunggah:</small>
                                                <img id="proof-live-preview" src="" alt="Pratinjau Bukti" class="ev-proof-preview">
                                            </div>
                                        </div>

                                        <button type="submit" class="btn w-100 text-center">
                                            <i class="fas fa-upload mr-1"></i>
                                            {{ $hasProof ? 'Perbarui Bukti Pembayaran' : 'Kirim Bukti Pembayaran' }}
                                        </button>
                                    </form>
                                </div>

                                <div class="d-flex flex-wrap" style="gap:10px;">
                                    <a href="{{ route('payment.show', $transaction->invoice_code) }}" class="btn" style="background:#002691;">
                                        <i class="fas fa-sync-alt mr-1"></i> Cek Status Verifikasi
                                    </a>
                                    <a href="{{ route('Home') }}" class="btn" style="background:#e9eef7; color:#002691;">
                                        <i class="fas fa-home mr-1"></i> Kembali ke Beranda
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1-click copy nomor rekening / e-wallet / nominal
    document.querySelectorAll('[data-copy]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const val = btn.getAttribute('data-copy') || '';
            if (!val) return;
            const orig = btn.innerHTML;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(val).then(function () {
                    btn.innerHTML = '<i class="fas fa-check mr-1"></i> Tersalin';
                    setTimeout(function () { btn.innerHTML = orig; }, 1600);
                });
            }
        });
    });

    // Live preview foto bukti sebelum upload
    const input = document.getElementById('payment_proof_input');
    const wrap = document.getElementById('proof-live-preview-wrap');
    const img = document.getElementById('proof-live-preview');
    if (input && wrap && img) {
        input.addEventListener('change', function () {
            const file = input.files && input.files[0];
            if (!file) {
                wrap.hidden = true;
                return;
            }
            const reader = new FileReader();
            reader.onload = function (e) {
                img.src = e.target.result;
                wrap.hidden = false;
            };
            reader.readAsDataURL(file);
        });
    }
});
</script>
@endpush
