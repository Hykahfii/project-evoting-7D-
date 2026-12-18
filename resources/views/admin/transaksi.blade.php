@extends('admin.layouts.app')

@section('title', 'Verifikasi Pembayaran — E-Voting')
@section('page_title', $isSuperAdmin ? 'Verifikasi Pembayaran' : 'Riwayat Transaksi')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <strong>Berhasil!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        @if (session('info'))
            <div class="alert alert-info alert-dismissible fade show">
                {{ session('info') }}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        {{-- RINGKASAN KEUANGAN SUPER ADMIN --}}
        @if ($isSuperAdmin && $summary)

            <div class="row mb-3">

                {{-- TOTAL TRANSAKSI --}}
                <div class="col-xl-3 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <p class="text-muted mb-2">Total Transaksi</p>
                            <h3 class="mb-1">{{ number_format($summary['total'], 0, ',', '.') }}</h3>
                            <small class="text-muted">Seluruh transaksi tercatat</small>
                        </div>
                    </div>
                </div>

                {{-- MENUNGGU VERIFIKASI --}}
                <div class="col-xl-3 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <p class="text-muted mb-2">Menunggu Verifikasi</p>
                            <h3 class="text-warning mb-1">
                                {{ number_format($summary['pending'], 0, ',', '.') }}
                            </h3>
                            <small class="text-muted">
                                {{ number_format($summary['proof_uploaded'] ?? 0, 0, ',', '.') }} sudah upload bukti transfer
                            </small>
                        </div>
                    </div>
                </div>

                {{-- PEMBAYARAN LUNAS --}}
                <div class="col-xl-3 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <p class="text-muted mb-2">Pembayaran Lunas</p>
                            <h3 class="text-success mb-1">
                                {{ number_format($summary['paid'], 0, ',', '.') }}
                            </h3>
                            <small class="text-muted">
                                Pendapatan: Rp {{ number_format($summary['revenue'], 0, ',', '.') }}
                            </small>
                        </div>
                    </div>
                </div>

                {{-- DIBATALKAN --}}
                <div class="col-xl-3 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <p class="text-muted mb-2">Transaksi Dibatalkan</p>
                            <h3 class="text-danger mb-1">
                                {{ number_format($summary['cancelled'], 0, ',', '.') }}
                            </h3>
                            <small class="text-muted">Transaksi tidak dilanjutkan</small>
                        </div>
                    </div>
                </div>

            </div>

        @endif

        {{-- FILTER DAN PENCARIAN --}}
        <div class="card mb-4">
            <div class="card-body">

                <h4 class="card-title mb-3">
                    {{ $isSuperAdmin ? 'Filter Transaksi Pembayaran' : 'Cari Riwayat Pembayaran' }}
                </h4>

                <form method="GET" action="{{ url()->current() }}">

                    <div class="row">

                        {{-- PENCARIAN --}}
                        <div class="col-lg-4 col-md-6 mb-3">
                            <label>Pencarian</label>
                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Invoice, panitia, metode, pengirim..."
                                value="{{ $search ?? '' }}"
                            >
                        </div>

                        {{-- STATUS --}}
                        <div class="col-lg-2 col-md-6 mb-3">
                            <label>Status Pembayaran</label>
                            <select name="status" class="form-control">
                                <option value="">Semua Status</option>
                                <option value="proof_uploaded" {{ ($status ?? '') === 'proof_uploaded' ? 'selected' : '' }}>
                                    Bukti Terkirim (Siap Cek)
                                </option>
                                <option value="pending" {{ ($status ?? '') === 'pending' ? 'selected' : '' }}>
                                    Menunggu Pembayaran
                                </option>
                                <option value="paid" {{ ($status ?? '') === 'paid' ? 'selected' : '' }}>
                                    Lunas
                                </option>
                                <option value="cancelled" {{ ($status ?? '') === 'cancelled' ? 'selected' : '' }}>
                                    Dibatalkan
                                </option>
                            </select>
                        </div>

                        {{-- TANGGAL AWAL --}}
                        <div class="col-lg-2 col-md-6 mb-3">
                            <label>Dari Tanggal</label>
                            <input
                                type="date"
                                name="date_from"
                                class="form-control"
                                value="{{ $dateFrom ?? '' }}"
                            >
                        </div>

                        {{-- TANGGAL AKHIR --}}
                        <div class="col-lg-2 col-md-6 mb-3">
                            <label>Sampai Tanggal</label>
                            <input
                                type="date"
                                name="date_to"
                                class="form-control"
                                value="{{ $dateTo ?? '' }}"
                            >
                        </div>

                        {{-- TOMBOL --}}
                        <div class="col-lg-2 col-md-12 mb-3 d-flex align-items-end">
                            <div class="d-flex w-100" style="gap:6px;">
                                <button type="submit" class="btn btn-primary flex-grow-1">
                                    <i class="feather-search"></i> Cari
                                </button>

                                <a href="{{ url()->current() }}"
                                   class="btn btn-light"
                                   title="Reset Filter">
                                    <i class="feather-refresh-ccw"></i>
                                </a>
                            </div>
                        </div>

                    </div>

                </form>
            </div>
        </div>

        {{-- TABEL TRANSAKSI --}}
        <div class="card">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                    <h4 class="card-title mb-0">
                        {{ $isSuperAdmin
                            ? 'Seluruh Transaksi Pembayaran Paket'
                            : 'Riwayat Pembayaran Anda' }}
                    </h4>

                    <span class="text-muted small">
                        {{ $transactions->count() }} transaksi ditemukan
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-centered mb-0 js-admin-datatable" data-page-length="10" data-auto-number="true" data-empty-text="Tidak ada transaksi yang sesuai dengan pencarian.">

                        <thead class="thead-light">
                            <tr>
                                <th class="text-center" style="width:45px;">No</th>
                                <th>Invoice</th>

                                @if ($isSuperAdmin)
                                    <th>Panitia</th>
                                @endif

                                <th>Sekolah / Kegiatan</th>
                                <th>Paket</th>
                                <th>Nominal</th>
                                <th>Metode</th>
                                <th data-orderable="false">Bukti Transfer</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th class="text-center" data-orderable="false">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($transactions as $tx)

                                <tr>
                                    {{-- NO --}}
                                    <td class="text-center">{{ $loop->iteration }}</td>

                                    {{-- INVOICE --}}
                                    <td class="text-nowrap">
                                        <code style="font-size:12px;">{{ $tx->invoice_code }}</code>
                                    </td>

                                    {{-- PANITIA --}}
                                    @if ($isSuperAdmin)
                                        <td>
                                            {{ $tx->user->name ?? '-' }}
                                            <br>
                                            <small class="text-muted">
                                                {{ $tx->user->email ?? '' }}
                                            </small>
                                        </td>
                                    @endif

                                    {{-- ORGANISASI --}}
                                    <td>
                                        <strong>{{ $tx->school_name }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            {{ $tx->election_title }}
                                        </small>
                                    </td>

                                    {{-- PAKET --}}
                                    <td class="text-nowrap">
                                        {{ $tx->package->name ?? '-' }}
                                    </td>

                                    {{-- NOMINAL --}}
                                    <td class="font-weight-bold text-nowrap">
                                        {{ $tx->formattedAmount() }}
                                    </td>

                                    {{-- METODE --}}
                                    <td class="text-nowrap">
                                        <span class="badge {{ ($tx->payment_category ?? 'ewallet') === 'bank_transfer' ? 'badge-soft-info' : 'badge-soft-primary' }}">
                                            {{ $tx->payment_method }}
                                        </span>
                                    </td>

                                    {{-- BUKTI TRANSFER --}}
                                    <td class="text-nowrap">
                                        @if ($tx->hasProof())
                                            <button type="button"
                                                    class="btn btn-xs btn-outline-info d-inline-flex align-items-center"
                                                    style="gap:6px;"
                                                    data-toggle="modal"
                                                    data-target="#proofModal-{{ $tx->id }}">
                                                <img src="{{ $tx->proofUrl() }}"
                                                     alt="Bukti"
                                                     style="width:24px; height:24px; object-fit:cover; border-radius:4px;">
                                                <span>Lihat Bukti</span>
                                            </button>
                                        @else
                                            <span class="badge badge-light text-muted">Belum Upload</span>
                                        @endif
                                    </td>

                                    {{-- STATUS --}}
                                    <td>
                                        @if ($tx->status === 'paid')
                                            <span class="badge badge-success">Lunas</span>
                                        @elseif ($tx->status === 'pending' && $tx->hasProof())
                                            <span class="badge badge-info">Bukti Terkirim</span>
                                        @elseif ($tx->status === 'pending')
                                            <span class="badge badge-warning">Menunggu Pembayaran</span>
                                        @else
                                            <span class="badge badge-secondary">Dibatalkan</span>
                                        @endif
                                    </td>

                                    {{-- TANGGAL --}}
                                    <td class="text-nowrap">
                                        {{ $tx->created_at->format('d M Y H:i') }}
                                    </td>

                                    {{-- AKSI --}}
                                    <td class="text-nowrap">
                                        @if ($isSuperAdmin && $tx->status === 'pending')

                                            {{-- VERIFIKASI --}}
                                            <form
                                                action="{{ route('admin.transaksi.verify', $tx) }}"
                                                method="POST"
                                                style="display:inline;"
                                            >
                                                @csrf

                                                <button
                                                    type="submit"
                                                    class="btn btn-xs btn-success"
                                                    onclick="return confirm('Verifikasi transaksi {{ $tx->invoice_code }} sebagai Lunas dan aktifkan paket?')"
                                                >
                                                    Verifikasi
                                                </button>
                                            </form>

                                            {{-- BATAL --}}
                                            <form
                                                action="{{ route('admin.transaksi.cancel', $tx) }}"
                                                method="POST"
                                                style="display:inline;"
                                            >
                                                @csrf

                                                <button
                                                    type="submit"
                                                    class="btn btn-xs btn-outline-danger"
                                                    onclick="return confirm('Batalkan transaksi {{ $tx->invoice_code }}?')"
                                                >
                                                    Batal
                                                </button>
                                            </form>

                                        @else

                                            {{-- DETAIL PEMBAYARAN --}}
                                            <a
                                                href="{{ route('payment.show', $tx->invoice_code) }}"
                                                class="btn btn-xs btn-outline-primary"
                                            >
                                                Detail Bayar
                                            </a>

                                        @endif
                                    </td>
                                </tr>

                            @endforeach

                        </tbody>

                    </table>
                </div>

            </div>
        </div>

        {{-- MODAL PRATINJAU BUKTI TRANSFER --}}
        @foreach ($transactions as $tx)
            @if ($tx->hasProof())
                <div class="modal fade" id="proofModal-{{ $tx->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    Bukti Pembayaran &mdash; <code>{{ $tx->invoice_code }}</code>
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="row align-items-start">
                                    <div class="col-md-7 text-center mb-3 mb-md-0">
                                        <a href="{{ $tx->proofUrl() }}" target="_blank" title="Buka di tab baru">
                                            <img src="{{ $tx->proofUrl() }}"
                                                 alt="Bukti Transfer {{ $tx->invoice_code }}"
                                                 class="img-fluid rounded border"
                                                 style="max-height:420px; object-fit:contain;">
                                        </a>
                                        <div class="mt-2">
                                            <a href="{{ $tx->proofUrl() }}" target="_blank" class="small text-primary">
                                                Buka gambar ukuran penuh &nearr;
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <table class="table table-sm table-borderless mb-0">
                                            <tr>
                                                <td class="text-muted">Panitia</td>
                                                <td class="font-weight-medium">{{ $tx->user->name ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Sekolah</td>
                                                <td class="font-weight-medium">{{ $tx->school_name }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Paket</td>
                                                <td class="font-weight-medium">{{ $tx->package->name ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Nominal</td>
                                                <td class="font-weight-bold text-primary">{{ $tx->formattedAmount() }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Metode</td>
                                                <td>{{ $tx->payment_method }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Pengirim</td>
                                                <td>{{ $tx->sender_name ?: '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Diunggah</td>
                                                <td>{{ $tx->proof_uploaded_at ? $tx->proof_uploaded_at->format('d M Y H:i') : '-' }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer justify-content-between">
                                <a href="{{ route('payment.show', $tx->invoice_code) }}" class="btn btn-light btn-sm">
                                    Buka Halaman Invoice
                                </a>
                                <div>
                                    @if ($isSuperAdmin && $tx->status === 'pending')
                                        <form action="{{ route('admin.transaksi.cancel', $tx) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger btn-sm"
                                                    onclick="return confirm('Batalkan transaksi {{ $tx->invoice_code }}?')">
                                                Batalkan
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.transaksi.verify', $tx) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm"
                                                    onclick="return confirm('Verifikasi transaksi {{ $tx->invoice_code }} sebagai Lunas?')">
                                                Verifikasi Lunas
                                            </button>
                                        </form>
                                    @endif
                                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach

    </div>
</div>
@endsection
