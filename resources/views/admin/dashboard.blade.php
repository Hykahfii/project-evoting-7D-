@extends('admin.layouts.app')

@section('content')

<div class="page-content">
    <div class="container-fluid">

        <!-- ===================================== -->
        <!-- 1. KARTU PENJUALAN PAKET -->
        <!-- ===================================== -->

        <div class="row sales-overview">

            @foreach($salesPackages as $package)

                <div class="col-xl-3 col-lg-4 col-md-6 mb-3">

                    <a href="{{ route('admin.penjualan.index', ['paket' => $package->slug]) }}"
                       class="sales-card-link">

                        <div class="sales-modern-card">

                            <div class="sales-card-top">

                                <div>
                                    <span class="sales-card-label">
                                        PENJUALAN PAKET
                                    </span>

                                    <h6 class="sales-card-name">
                                        {{ $package->name }}
                                    </h6>
                                </div>

                                <div class="sales-card-icon">
                                    <i class="mdi mdi-package-variant-closed"></i>
                                </div>

                            </div>

                            <div class="sales-card-amount">
                                <span class="sales-currency">Rp</span>{{ number_format($package->monthly_revenue ?? 0, 0, ',', '.') }}
                            </div>

                            <div class="sales-card-bottom">

                                <span class="sales-card-period">
                                    <span class="sales-status-dot"></span>
                                    Bulan ini
                                </span>

                                <span class="sales-card-arrow">
                                    <i class="mdi mdi-arrow-up-right"></i>
                                </span>

                            </div>

                        </div>

                    </a>

                </div>

            @endforeach


            <!-- TOTAL SEMUA PAKET -->

            <div class="col-xl-3 col-lg-4 col-md-6 mb-3">

                <a href="{{ route('admin.penjualan.index', ['paket' => 'semua']) }}"
                   class="sales-card-link">

                    <div class="sales-modern-card sales-total-card">

                        <div class="sales-card-top">

                            <div>
                                <span class="sales-card-label">
                                    TOTAL PENDAPATAN
                                </span>

                                <h6 class="sales-card-name">
                                    Semua Paket
                                </h6>
                            </div>

                            <div class="sales-card-icon sales-total-icon">
                                <i class="mdi mdi-chart-box"></i>
                            </div>

                        </div>

                        <div class="sales-card-amount">
                            <span class="sales-currency">Rp</span>{{ number_format($monthlyTotalRevenue ?? 0, 0, ',', '.') }}
                        </div>

                        <div class="sales-card-bottom">

                            <span class="sales-card-period">
                                <span class="sales-status-dot"></span>
                                Akumulasi bulan ini
                            </span>

                            <span class="sales-card-arrow">
                                <i class="mdi mdi-arrow-up-right"></i>
                            </span>

                        </div>

                    </div>

                </a>

            </div>

        </div>


        <!-- ===================================== -->
        <!-- 2. GRAFIK DASHBOARD -->
        <!-- ===================================== -->

        <div class="row dashboard-analytics">

            <!-- GRAFIK PAKET TERLARIS -->

            <div class="col-xl-4 col-lg-5 col-md-6 mb-3">

                <div class="card h-100 dashboard-chart-card">

                    <div class="card-body">

                        <h4 class="card-title">
                            Paket Terlaris
                        </h4>

                        <p class="card-subtitle mb-3">
                            Distribusi transaksi berhasil berdasarkan paket bulan ini
                        </p>

                        <div style="position: relative; height: 250px;">
                            <canvas id="packageSalesDonut"></canvas>
                        </div>

                    </div>

                </div>

            </div>


            <!-- GRAFIK PERBANDINGAN PENJUALAN -->

          <div class="col-xl-8 col-lg-7 col-md-6 mb-3">
    <div class="card h-100 dashboard-chart-card">
        <div class="card-body">

            <h4 class="card-title">
                Perbandingan Penjualan Paket
            </h4>

            <p class="card-subtitle mb-3">
                Jumlah transaksi setiap paket berdasarkan bulan
            </p>

            <div style="position: relative; height: 300px;">
                <canvas id="packageComparisonChart"></canvas>
            </div>

        </div>
    </div>
</div>


        <!-- ===================================== -->
        <!-- 3. LIMA TRANSAKSI PAKET TERBARU -->
        <!-- ===================================== -->

        <div class="row">

            <div class="col-12">

                <div class="card">

                    <div class="card-body">

                        <h4 class="card-title">
                            5 Transaksi Paket Terbaru
                        </h4>

                        <p class="card-subtitle mb-4">
                            Riwayat pembelian terbaru dari seluruh paket
                        </p>

                        <div class="table-responsive">

                            <table class="table table-centered table-striped table-nowrap">

                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Pelanggan / Sekolah</th>
                                        <th>Invoice</th>
                                        <th>Paket</th>
                                        <th>Nominal</th>
                                        <th>Metode Pembayaran</th>
                                        <th>Status</th>
                                        <th>Tanggal Transaksi</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse($recentTransactions as $transaction)

                                        <tr>

                                            <td>
                                                {{ $loop->iteration }}
                                            </td>

                                            <td>
                                                <span class="font-weight-semibold">
                                                    {{ $transaction->school_name ?: ($transaction->user->name ?? '-') }}
                                                </span>
                                            </td>

                                            <td>
                                                {{ $transaction->invoice_code ?? '-' }}
                                            </td>

                                            <td>
                                                {{ $transaction->package->name ?? 'Paket tidak tersedia' }}
                                            </td>

                                            <td>
                                                Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                            </td>

                                            <td>
                                                {{ strtoupper($transaction->payment_method ?? '-') }}
                                            </td>

                                            <td>

                                                @if($transaction->status === 'paid')

                                                    <span class="badge badge-success">
                                                        Lunas
                                                    </span>

                                                @elseif($transaction->status === 'pending')

                                                    <span class="badge badge-warning">
                                                        Menunggu
                                                    </span>

                                                @elseif($transaction->status === 'cancelled')

                                                    <span class="badge badge-danger">
                                                        Dibatalkan
                                                    </span>

                                                @else

                                                    <span class="badge badge-secondary">
                                                        {{ ucfirst($transaction->status) }}
                                                    </span>

                                                @endif

                                            </td>

                                            <td>
                                                {{ $transaction->created_at
                                                    ? $transaction->created_at->format('d/m/Y H:i')
                                                    : '-' }}
                                            </td>

                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="8" class="text-center text-muted py-4">
                                                Belum ada transaksi paket.
                                            </td>
                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>


                        <!-- LIHAT SEMUA RIWAYAT -->

                        <div class="text-right mt-3">

                            <a href="{{ route('admin.penjualan.index', ['paket' => 'semua']) }}"
                               class="btn btn-primary btn-sm">

                                Lihat Semua Riwayat
                                <i class="mdi mdi-arrow-right ml-1"></i>

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
</div>

@endsection
