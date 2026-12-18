@extends('admin.layouts.app')

@section('content')

<div class="page-content">
    <div class="container-fluid">

        {{-- HEADER HALAMAN --}}
        <div class="row align-items-center mb-4">
            <div class="col-md-8">
                <h4 class="mb-1">Riwayat Penjualan {{ $packageName }}</h4>
                <p class="text-muted mb-0">
                    Laporan transaksi paket E-Voting OSIS
                </p>
            </div>

            <div class="col-md-4 text-md-right mt-3 mt-md-0">
                <a href="{{ route('AdminDashboard') }}"
                   class="btn btn-secondary">
                    <i class="feather-arrow-left mr-1"></i>
                    Kembali ke Dashboard
                </a>
            </div>
        </div>


        {{-- FILTER BULAN DAN TAHUN --}}
        <div class="card">
            <div class="card-body">

                <form method="GET"
                      action="{{ route('admin.penjualan.index', ['paket' => $paket]) }}">

                    <div class="row align-items-end">

                        <div class="col-md-4 mb-3">
                            <label for="month">Pilih Bulan</label>

                            <select name="month"
                                    id="month"
                                    class="form-control">

                                <option value="">Semua Bulan</option>

                                @foreach([
                                    1 => 'Januari',
                                    2 => 'Februari',
                                    3 => 'Maret',
                                    4 => 'April',
                                    5 => 'Mei',
                                    6 => 'Juni',
                                    7 => 'Juli',
                                    8 => 'Agustus',
                                    9 => 'September',
                                    10 => 'Oktober',
                                    11 => 'November',
                                    12 => 'Desember'
                                ] as $number => $name)

                                    <option value="{{ $number }}"
                                        {{ (string) $month === (string) $number ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>

                                @endforeach

                            </select>
                        </div>


                        <div class="col-md-4 mb-3">
                            <label for="year">Pilih Tahun</label>

                            <select name="year"
                                    id="year"
                                    class="form-control">

                                @for($y = now()->year; $y >= now()->year - 10; $y--)

                                    <option value="{{ $y }}"
                                        {{ (int) $year === $y ? 'selected' : '' }}>
                                        {{ $y }}
                                    </option>

                                @endfor

                            </select>
                        </div>


                        <div class="col-md-4 mb-3">
                            <button type="submit"
                                    class="btn btn-primary">
                                <i class="feather-filter mr-1"></i>
                                Tampilkan
                            </button>

                            <a href="{{ route('admin.penjualan.index', ['paket' => $paket]) }}"
                               class="btn btn-light">
                                Reset
                            </a>
                        </div>

                    </div>

                </form>

            </div>
        </div>


        {{-- RINGKASAN PENJUALAN --}}
        <div class="row">

            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">

                        <h6 class="text-uppercase text-muted font-size-12 mb-3">
                            Total Pendapatan
                        </h6>

                        <h3 class="text-primary mb-0">
                            Rp {{ number_format($totalSales, 0, ',', '.') }}
                        </h3>

                        <small class="text-muted">
                            {{ $packageName }}
                            -
                            {{ $month ? \Carbon\Carbon::create()->month($month)->translatedFormat('F') : 'Semua Bulan' }}
                            {{ $year }}
                        </small>

                    </div>
                </div>
            </div>


            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">

                        <h6 class="text-uppercase text-muted font-size-12 mb-3">
                            Jumlah Transaksi Lunas
                        </h6>

                        <h3 class="text-success mb-0">
                            {{ number_format($totalTransactions, 0, ',', '.') }}
                            <small class="font-size-14">Transaksi</small>
                        </h3>

                        <small class="text-muted">
                            Total transaksi berhasil dibayar
                        </small>

                    </div>
                </div>
            </div>

        </div>


        {{-- TABEL RIWAYAT TRANSAKSI --}}
        <div class="card">

            <div class="card-header bg-transparent">
                <h5 class="card-title mb-0">
                    <i class="feather-list mr-1"></i>
                    Daftar Riwayat Penjualan
                </h5>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-striped table-hover table-centered mb-0 js-admin-datatable" data-page-length="10" data-auto-number="true" data-empty-text="Belum ada transaksi penjualan pada periode ini.">

                        <thead class="thead-light">
                            <tr>
                                <th class="text-center" style="width:45px;">No</th>
                                <th>Tanggal Pembayaran</th>
                                <th>Nama Pembeli</th>
                                <th>Paket</th>
                                <th>Nominal</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($transactions as $transaction)

                                <tr>
                                    <td class="text-center">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        {{ $transaction->paid_at
                                            ? \Carbon\Carbon::parse($transaction->paid_at)->format('d/m/Y H:i')
                                            : '-' }}
                                    </td>

                                    <td>
                                        {{ $transaction->user->name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $transaction->package->name
                                            ?? $transaction->package->title
                                            ?? '-' }}
                                    </td>

                                    <td>
                                        <strong>
                                            Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                        </strong>
                                    </td>

                                    <td>
                                        <span class="badge badge-soft-success">
                                            Lunas
                                        </span>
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
