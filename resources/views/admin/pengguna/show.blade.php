@extends('admin.layouts.app')

@section('title', 'Detail Pengguna')
@section('page_title', 'Detail Pengguna')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- Tombol Kembali -->
        <div class="mb-3">
            <a href="{{ route('admin.pengguna.index') }}" class="btn btn-light">
                <i class="feather-arrow-left"></i> Kembali ke Manajemen Pengguna
            </a>
        </div>

        <!-- INFORMASI AKUN -->
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                    <div>
                        <h4 class="card-title mb-1">Informasi Pengguna</h4>
                        <p class="text-muted mb-0">
                            Informasi akun panitia dan organisasi yang terdaftar.
                        </p>
                    </div>

                    <span class="badge badge-primary">Akun Panitia</span>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Nama Panitia</small>
                        <h6>{{ $user->name }}</h6>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Email / Username</small>
                        <h6>{{ $user->email }}</h6>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Nama Organisasi</small>
                        <h6>{{ $user->school_name ?: '-' }}</h6>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Tanggal Registrasi</small>
                        <h6>{{ $user->created_at?->format('d F Y, H:i') ?? '-' }}</h6>
                    </div>
                </div>
            </div>
        </div>

        <!-- INFORMASI LANGGANAN -->
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-3">Informasi Langganan</h4>

                @if($transaction)
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <small class="text-muted">Paket Terakhir</small>
                            <h5>{{ $transaction->package?->name ?? '-' }}</h5>
                        </div>

                        <div class="col-md-4 mb-3">
                            <small class="text-muted">Harga Paket</small>
                            <h5>
                                Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                            </h5>
                        </div>

                        <div class="col-md-4 mb-3">
                            <small class="text-muted">Status Pembayaran</small>
                            <div>
                                @if($transaction->status === 'paid')
                                    <span class="badge badge-success">Lunas</span>
                                @elseif($transaction->status === 'pending')
                                    <span class="badge badge-warning">Menunggu Pembayaran</span>
                                @elseif($transaction->status === 'cancelled')
                                    <span class="badge badge-danger">Dibatalkan</span>
                                @else
                                    <span class="badge badge-secondary">
                                        {{ ucfirst($transaction->status) }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <small class="text-muted">Kode Invoice</small>
                            <h6>{{ $transaction->invoice_code }}</h6>
                        </div>

                        <div class="col-md-4 mb-3">
                            <small class="text-muted">Metode Pembayaran</small>
                            <h6>{{ $transaction->payment_method ?: '-' }}</h6>
                        </div>

                        <div class="col-md-4 mb-3">
                            <small class="text-muted">Tanggal Pembayaran</small>
                            <h6>{{ $transaction->paid_at?->format('d F Y, H:i') ?? '-' }}</h6>
                        </div>
                    </div>
                @else
                    <div class="alert alert-info mb-0">
                        Pengguna ini belum memiliki transaksi berlangganan.
                    </div>
                @endif
            </div>
        </div>

        <!-- RIWAYAT TRANSAKSI -->
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-3">Riwayat Transaksi</h4>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-centered mb-0 js-admin-datatable" data-page-length="10" data-auto-number="true" data-empty-text="Belum ada riwayat transaksi.">
                        <thead class="thead-light">
                            <tr>
                                <th>No.</th>
                                <th>Invoice</th>
                                <th>Paket</th>
                                <th>Jumlah</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($user->transactions as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->invoice_code }}</td>
                                    <td>{{ $item->package?->name ?? '-' }}</td>
                                    <td>
                                        Rp {{ number_format($item->amount, 0, ',', '.') }}
                                    </td>
                                    <td>{{ $item->created_at?->format('d/m/Y') ?? '-' }}</td>
                                    <td>
                                        @if($item->status === 'paid')
                                            <span class="badge badge-success">Lunas</span>
                                        @elseif($item->status === 'pending')
                                            <span class="badge badge-warning">Pending</span>
                                        @elseif($item->status === 'cancelled')
                                            <span class="badge badge-danger">Dibatalkan</span>
                                        @else
                                            <span class="badge badge-secondary">
                                                {{ ucfirst($item->status) }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ROOM DAN TOKEN -->
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-1">Room dan Token Voting</h4>
                <p class="text-muted mb-4">
                    Informasi ruang pemilihan, token panitia, dan token peserta.
                </p>

                @forelse($user->elections as $room)
                    <div class="border rounded p-3 mb-4">

                        <div class="d-flex justify-content-between align-items-start flex-wrap mb-3">
                            <div>
                                <h5 class="mb-1">{{ $room->title }}</h5>
                                <p class="text-muted mb-0">
                                    {{ $room->school_name }}
                                </p>
                            </div>

                            @if($room->is_active)
                                <span class="badge badge-success">Room Aktif</span>
                            @else
                                <span class="badge badge-secondary">Room Nonaktif</span>
                            @endif
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <small class="text-muted">Paket Room</small>
                                <h6>{{ $room->package?->name ?? '-' }}</h6>
                            </div>

                            <div class="col-md-4 mb-3">
                                <small class="text-muted">Periode</small>
                                <h6>{{ $room->period ?: '-' }}</h6>
                            </div>

                            <div class="col-md-4 mb-3">
                                <small class="text-muted">Lokasi</small>
                                <h6>{{ $room->location ?: '-' }}</h6>
                            </div>

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Mulai Pemilihan</small>
                                <h6>{{ $room->start_time?->format('d/m/Y H:i') ?? '-' }}</h6>
                            </div>

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Selesai Pemilihan</small>
                                <h6>{{ $room->end_time?->format('d/m/Y H:i') ?? '-' }}</h6>
                            </div>
                        </div>

                        <hr>

                        <!-- TOKEN PANITIA -->
                        <h6 class="mb-2">Token Panitia</h6>
                        <div class="alert alert-light border">
                            <div class="d-flex justify-content-between align-items-center flex-wrap">
                                <div>
                                    <small class="text-muted">
                                        Token untuk akses room dan pratinjau berulang
                                    </small>
                                    <div class="mt-1">
                                        <code>{{ $room->panitia_token ?: 'Belum tersedia' }}</code>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TOKEN PESERTA -->
                        <div class="d-flex justify-content-between align-items-center flex-wrap mb-2">
                            <h6 class="mb-0">Token Peserta</h6>
                            <span class="badge badge-info">
                                Total {{ $room->voterTokens->count() }} Token
                            </span>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="alert alert-light border mb-2">
                                    <small class="text-muted">Total Token</small>
                                    <h4 class="mb-0">{{ $room->voterTokens->count() }}</h4>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="alert alert-light border mb-2">
                                    <small class="text-muted">Sudah Digunakan</small>
                                    <h4 class="text-success mb-0">
                                        {{ $room->voterTokens->where('is_used', true)->count() }}
                                    </h4>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="alert alert-light border mb-2">
                                    <small class="text-muted">Belum Digunakan</small>
                                    <h4 class="text-warning mb-0">
                                        {{ $room->voterTokens->where('is_used', false)->count() }}
                                    </h4>
                                </div>
                            </div>
                        </div>

                        @if($room->voterTokens->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered table-striped table-hover table-centered mb-0 js-admin-datatable" data-page-length="10" data-auto-number="true" data-empty-text="Belum ada token peserta.">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>No.</th>
                                            <th>Nama Peserta</th>
                                            <th>Kelas</th>
                                            <th>Kode Token</th>
                                            <th>Status Token</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach($room->voterTokens as $token)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $token->student_name ?: '-' }}</td>
                                                <td>{{ $token->kelas ?: '-' }}</td>
                                                <td><code>{{ $token->token }}</code></td>
                                                <td>
                                                    @if($token->is_used)
                                                        <span class="badge badge-success">
                                                            Sudah Digunakan
                                                        </span>
                                                    @else
                                                        <span class="badge badge-warning">
                                                            Belum Digunakan
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted mb-0">
                                Belum ada token peserta yang dibuat untuk room ini.
                            </p>
                        @endif

                    </div>
                @empty
                    <div class="alert alert-info mb-0">
                        Pengguna ini belum memiliki room voting.
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection
