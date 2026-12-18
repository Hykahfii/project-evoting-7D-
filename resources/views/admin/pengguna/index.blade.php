@extends('admin.layouts.app')

@section('title', 'Manajemen Pengguna — E-Voting')
@section('page_title', 'Manajemen Pengguna')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        {{-- HEADER --}}
        <div class="row align-items-center mb-3">
            <div class="col-md-8">
                <h4 class="mb-1">Manajemen Pengguna</h4>
                <p class="text-muted mb-0">
                    Pantau pelanggan, paket berlangganan, dan akses token E-Voting.
                </p>
            </div>
        </div>

        {{-- RINGKASAN --}}
        <div class="row mb-3">

            <div class="col-md-4 mb-3">
                <div class="card mb-0">
                    <div class="card-body">
                        <small class="text-muted">Total Panitia Terdaftar</small>
                        <h3 class="mb-0">
                            {{ $users->count() }}
                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card mb-0">
                    <div class="card-body">
                        <small class="text-muted">Total Kegiatan Voting</small>
                        <h3 class="mb-0 text-primary">
                            {{ $users->sum(fn($user) => $user->elections->count()) }}
                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card mb-0">
                    <div class="card-body">
                        <small class="text-muted">Total Token Peserta</small>
                        <h3 class="mb-0 text-success">
                            {{ $users->sum(fn($user) => $user->elections->sum(fn($election) => $election->voterTokens->count())) }}
                        </h3>
                    </div>
                </div>
            </div>

        </div>

        {{-- PENCARIAN --}}
        <div class="card mb-3">
            <div class="card-body">
                <form action="{{ route('admin.pengguna.index') }}"
                      method="GET">

                    <div class="row align-items-end">
                        <div class="col-md-9 mb-2">
                            <label>Cari Panitia / Organisasi</label>
                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   placeholder="Masukkan nama, email, atau organisasi..."
                                   value="{{ $search }}">
                        </div>

                        <div class="col-md-3 mb-2">
                            <button type="submit"
                                    class="btn btn-primary btn-block">
                                <i class="mdi mdi-magnify mr-1"></i>
                                Cari Pengguna
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>

        {{-- TABEL PENGGUNA --}}
        <div class="card">
            <div class="card-body">

                <h5 class="card-title mb-3">
                    Daftar Pelanggan E-Voting
                </h5>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-centered mb-0 js-admin-datatable" data-page-length="10" data-auto-number="true" data-empty-text="Belum ada pelanggan yang terdaftar.">

                        <thead class="thead-light">
                            <tr>
                                <th class="text-center" style="width:45px;">No</th>
                                <th>Nama Panitia</th>
                                <th>Organisasi</th>
                                <th>Paket</th>
                                <th>Token Room</th>
                                <th>Token Peserta</th>
                                <th>Status Pembayaran</th>
                                <th class="text-center" data-orderable="false">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($users as $user)

                                @php
                                    $latestTransaction = $user->transactions->first();

                                    $totalRooms = $user->elections->count();

                                    $totalTokens = $user->elections->sum(
                                        fn($election) => $election->voterTokens->count()
                                    );
                                @endphp

                                <tr>

                                    <td class="text-center">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        <strong>{{ $user->name }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            {{ $user->email }}
                                        </small>
                                    </td>

                                    <td>
                                        {{ $user->school_name ?: '-' }}
                                    </td>

                                    <td>
                                        @if($latestTransaction && $latestTransaction->package)
                                            <strong>
                                                {{ $latestTransaction->package->name }}
                                            </strong>
                                        @else
                                            <span class="text-muted">
                                                Belum ada paket
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="badge badge-info">
                                            {{ $totalRooms }} Room
                                        </span>
                                    </td>

                                    <td>
                                        <span class="badge badge-primary">
                                            {{ $totalTokens }} Token
                                        </span>
                                    </td>

                                    <td>
                                        @if($latestTransaction)
                                            @if($latestTransaction->status === 'paid')
                                                <span class="badge badge-success">
                                                    Lunas
                                                </span>
                                            @elseif($latestTransaction->status === 'pending')
                                                <span class="badge badge-warning">
                                                    Menunggu
                                                </span>
                                            @else
                                                <span class="badge badge-secondary">
                                                    {{ ucfirst($latestTransaction->status) }}
                                                </span>
                                            @endif
                                        @else
                                            <span class="badge badge-secondary">
                                                Belum Bertransaksi
                                            </span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <a href="{{ route('admin.pengguna.show', $user->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Detail Pengguna">

                                            <i class="mdi mdi-eye-outline"></i>
                                            Detail

                                        </a>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>
                </div>



            </div>
        </div>

    </div>
</div>
@endsection
