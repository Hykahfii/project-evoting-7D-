@extends('admin.layouts.app')

@section('title', 'Manajemen Paket — E-Voting OSIS')
@section('page_title', 'Manajemen Paket')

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

        {{-- HEADER HALAMAN --}}
        <div class="row align-items-center mb-3">
            <div class="col-md-8">
                <h4 class="mb-1">Daftar Paket E-Voting</h4>
                <p class="text-muted mb-0">
                    Kelola harga, kapasitas, dan status paket langganan.
                </p>
            </div>

            <div class="col-md-4 text-md-right mt-3 mt-md-0">
                <a href="{{ route('admin.paket.create') }}"
                   class="btn btn-primary">
                    <i class="mdi mdi-plus mr-1"></i>
                    Tambah Paket
                </a>
            </div>
        </div>

        {{-- RINGKASAN --}}
        <div class="row mb-3">
            <div class="col-md-4 mb-3">
                <div class="card mb-0">
                    <div class="card-body">
                        <small class="text-muted">Total Paket</small>
                        <h3 class="mb-0">{{ $packages->count() }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card mb-0">
                    <div class="card-body">
                        <small class="text-muted">Paket Aktif</small>
                        <h3 class="mb-0 text-success">
                            {{ $packages->where('is_active', true)->count() }}
                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card mb-0">
                    <div class="card-body">
                        <small class="text-muted">Paket Nonaktif</small>
                        <h3 class="mb-0 text-danger">
                            {{ $packages->where('is_active', false)->count() }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABEL PAKET --}}
        <div class="card">
            <div class="card-body">

                <h5 class="card-title mb-3">Daftar Paket Langganan</h5>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-centered mb-0 js-admin-datatable" data-page-length="10" data-auto-number="true" data-empty-text="Belum ada paket yang tersedia.">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-center" style="width:45px;">No</th>
                                <th>Nama Paket</th>
                                <th>Harga</th>
                                <th>Maks. Pemilih</th>
                                <th>Maks. Paslon</th>
                                <th>Status</th>
                                <th>Unggulan</th>
                                <th class="text-center" data-orderable="false">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($packages as $package)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>

                                    <td>
                                        <strong>{{ $package->name }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            {{ $package->slug }}
                                        </small>
                                    </td>

                                    <td class="font-weight-bold">
                                        {{ $package->formattedPrice() }}
                                    </td>

                                    <td>
                                        {{ $package->max_voters }} Pemilih
                                    </td>

                                    <td>
                                        {{ $package->max_candidates }} Paslon
                                    </td>

                                    <td>
                                        @if($package->is_active)
                                            <span class="badge badge-success">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="badge badge-secondary">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($package->is_featured)
                                            <span class="badge badge-primary">
                                                Unggulan
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <a href="{{ route('admin.paket.edit', $package) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit Paket">
                                            <i class="mdi mdi-pencil"></i>
                                        </a>

                                        <form action="{{ route('admin.paket.status', $package) }}"
                                              method="POST"
                                              class="d-inline">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="btn btn-sm btn-outline-warning"
                                                title="Ubah Status"
                                                onclick="return confirm('Ubah status paket ini?')">
                                                <i class="mdi mdi-power"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.paket.destroy', $package) }}"
                                              method="POST"
                                              class="d-inline">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Hapus Paket"
                                                onclick="return confirm('Yakin ingin menghapus paket ini?')">
                                                <i class="mdi mdi-trash-can-outline"></i>
                                            </button>
                                        </form>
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
