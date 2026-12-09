@extends('admin.layouts.app')

@section('title', 'Transaksi QRIS & Paket — E-Voting OSIS')
@section('page_title', $isSuperAdmin ? 'Verifikasi QRIS & Kelola Paket' : 'Riwayat Transaksi & Paket')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <strong>Berhasil!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif
        @if (session('info'))
            <div class="alert alert-info alert-dismissible fade show">
                {{ session('info') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif

        @if ($isSuperAdmin)
            <!-- Kelola Paket (Khusus Super Admin) -->
            <div class="row">
                @foreach ($packages as $pkg)
                    <div class="col-lg-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title text-primary mb-3">Pengaturan {{ $pkg->name }}</h5>
                                <form action="{{ route('admin.paket.update', $pkg) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label class="small">Nama Paket</label>
                                            <input type="text" name="name" class="form-control form-control-sm" value="{{ $pkg->name }}" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label class="small">Harga (Rp)</label>
                                            <input type="number" name="price" class="form-control form-control-sm" value="{{ $pkg->price }}" required>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label class="small">Maks. Pemilih (Token)</label>
                                            <input type="number" name="max_voters" class="form-control form-control-sm" value="{{ $pkg->max_voters }}" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label class="small">Maks. Paslon</label>
                                            <input type="number" name="max_candidates" class="form-control form-control-sm" value="{{ $pkg->max_candidates }}" required>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="small">Tagline</label>
                                        <input type="text" name="tagline" class="form-control form-control-sm" value="{{ $pkg->tagline }}">
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm">Simpan Pengaturan Paket</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Ringkasan Paket Aktif Panitia -->
            <div class="card mb-4">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center" style="gap:12px;">
                    <div>
                        <h5 class="mb-1 font-weight-bold">
                            Paket Aktif: {{ $userElection->package->name ?? 'Belum Berlangganan' }}
                        </h5>
                        <p class="text-muted small mb-0">
                            @if ($userElection)
                                Kuota: Maks. {{ $userElection->package->max_voters }} Pemilih &bull; Maks. {{ $userElection->package->max_candidates }} Paslon
                            @else
                                Pilih Paket A atau Paket B untuk mulai menggunakan platform E-Voting OSIS.
                            @endif
                        </p>
                    </div>
                    <div class="d-flex" style="gap:8px;">
                        <a href="{{ route('paket.show', 'paket-a') }}" class="btn btn-outline-primary btn-sm">Paket A</a>
                        <a href="{{ route('paket.show', 'paket-b') }}" class="btn btn-primary btn-sm">Upgrade Paket B</a>
                    </div>
                </div>
            </div>
        @endif

        <!-- Tabel Transaksi QRIS -->
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-3">
                    {{ $isSuperAdmin ? 'Seluruh Transaksi Pembayaran QRIS' : 'Riwayat Pembayaran QRIS Anda' }}
                </h4>
                <div class="table-responsive">
                    <table class="table table-hover table-centered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Invoice</th>
                                @if ($isSuperAdmin)<th>Panitia</th>@endif
                                <th>Sekolah / Kegiatan</th>
                                <th>Paket</th>
                                <th>Nominal</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transactions as $tx)
                                <tr>
                                    <td><code>{{ $tx->invoice_code }}</code></td>
                                    @if ($isSuperAdmin)
                                        <td>
                                            {{ $tx->user->name ?? '-' }}<br>
                                            <small class="text-muted">{{ $tx->user->email ?? '' }}</small>
                                        </td>
                                    @endif
                                    <td>
                                        <strong>{{ $tx->school_name }}</strong><br>
                                        <small class="text-muted">{{ $tx->election_title }}</small>
                                    </td>
                                    <td>{{ $tx->package->name ?? '-' }}</td>
                                    <td class="font-weight-bold">{{ $tx->formattedAmount() }}</td>
                                    <td><span class="badge badge-soft-primary">{{ $tx->payment_method }}</span></td>
                                    <td>
                                        @if ($tx->status === 'paid')
                                            <span class="badge badge-success">Lunas</span>
                                        @elseif ($tx->status === 'pending')
                                            <span class="badge badge-warning">Menunggu Pembayaran</span>
                                        @else
                                            <span class="badge badge-secondary">Dibatalkan</span>
                                        @endif
                                    </td>
                                    <td>{{ $tx->created_at->format('d M Y H:i') }}</td>
                                    <td>
                                        @if ($isSuperAdmin && $tx->status === 'pending')
                                            <form action="{{ route('admin.transaksi.verify', $tx) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-xs btn-success" onclick="return confirm('Verifikasi transaksi QRIS ini sebagai Lunas?')">
                                                    Verifikasi
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.transaksi.cancel', $tx) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-xs btn-outline-danger" onclick="return confirm('Batalkan transaksi ini?')">
                                                    Batal
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('payment.show', $tx->invoice_code) }}" class="btn btn-xs btn-outline-primary">Detail QRIS</a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="9" class="text-center text-muted py-4">Belum ada transaksi pembayaran QRIS.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
