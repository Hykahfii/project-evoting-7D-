@extends('admin.layouts.app')

@section('title', 'Dashboard — E-Voting OSIS')
@section('page_title', $isSuperAdmin ? 'Dashboard Super Admin' : 'Dashboard Panitia OSIS')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Berhasil!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif
        @if (session('info'))
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                {{ session('info') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif

        @if ($isSuperAdmin)
            <!-- ================= SUPER ADMIN DASHBOARD ================= -->
            <div class="row">
                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <span class="badge badge-soft-success float-right">QRIS Lunas</span>
                            <h6 class="text-muted text-uppercase mt-0">Total Pendapatan</h6>
                            <h3 class="mb-2 mt-3 font-weight-bold text-primary">
                                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                            </h3>
                            <small class="text-muted">{{ $paidTxCount }} transaksi terverifikasi</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <span class="badge badge-soft-warning float-right">Menunggu</span>
                            <h6 class="text-muted text-uppercase mt-0">Transaksi Pending</h6>
                            <h3 class="mb-2 mt-3 font-weight-bold text-warning">{{ $pendingTxCount }}</h3>
                            <small class="text-muted">Perlu verifikasi pembayaran QRIS</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <span class="badge badge-soft-info float-right">Aktif</span>
                            <h6 class="text-muted text-uppercase mt-0">Pemilihan Aktif</h6>
                            <h3 class="mb-2 mt-3 font-weight-bold">{{ $activeElectionsCount }}</h3>
                            <small class="text-muted">Sekolah / organisasi berjalan</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <span class="badge badge-soft-primary float-right">Real-Time</span>
                            <h6 class="text-muted text-uppercase mt-0">Total Suara Masuk</h6>
                            <h3 class="mb-2 mt-3 font-weight-bold">{{ $totalVotesAll }}</h3>
                            <small class="text-muted">Akumulasi seluruh pemilihan</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Transaksi QRIS Terbaru -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="card-title mb-0">Transaksi Pembayaran QRIS Terbaru</h4>
                                <a href="{{ route('admin.transaksi.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Invoice</th>
                                            <th>Panitia / Sekolah</th>
                                            <th>Paket</th>
                                            <th>Nominal</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($recentTransactions as $tx)
                                            <tr>
                                                <td><code>{{ $tx->invoice_code }}</code></td>
                                                <td>
                                                    <strong>{{ $tx->school_name }}</strong><br>
                                                    <small class="text-muted">{{ $tx->user->email ?? '-' }}</small>
                                                </td>
                                                <td>{{ $tx->package->name ?? '-' }}</td>
                                                <td class="font-weight-bold">{{ $tx->formattedAmount() }}</td>
                                                <td>
                                                    @if ($tx->status === 'paid')
                                                        <span class="badge badge-success">Lunas</span>
                                                    @elseif ($tx->status === 'pending')
                                                        <span class="badge badge-warning">Pending</span>
                                                    @else
                                                        <span class="badge badge-secondary">Batal</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($tx->status === 'pending')
                                                        <form action="{{ route('admin.transaksi.verify', $tx) }}" method="POST" style="display:inline;">
                                                            @csrf
                                                            <button type="submit" class="btn btn-xs btn-success" onclick="return confirm('Verifikasi transaksi QRIS ini sebagai Lunas?')">
                                                                Verifikasi Lunas
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="text-muted small">Selesai</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada transaksi.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title mb-3">Ringkasan Paket Langganan</h4>
                            @foreach ($packages as $pkg)
                                <div class="p-3 mb-3 rounded border bg-light">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <strong class="text-primary">{{ $pkg->name }}</strong>
                                        <span class="badge badge-primary">{{ $pkg->formattedPrice() }}</span>
                                    </div>
                                    <div class="mt-2 small text-muted">
                                        Kuota: <strong>{{ $pkg->max_voters }} Pemilih</strong> &bull; <strong>{{ $pkg->max_candidates }} Paslon</strong>
                                    </div>
                                </div>
                            @endforeach
                            <a href="{{ route('admin.transaksi.index') }}" class="btn btn-primary btn-block btn-sm">Kelola Harga &amp; Kuota Paket</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Daftar Pemilihan Aktif -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title mb-3">Daftar Pemilihan Aktif per Sekolah</h4>
                            <div class="table-responsive">
                                <table class="table table-centered table-hover mb-0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Sekolah &amp; Kegiatan</th>
                                            <th>Paket Aktif</th>
                                            <th>Token Panitia</th>
                                            <th>Paslon</th>
                                            <th>Token Pemilih</th>
                                            <th>Suara Masuk</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($elections as $el)
                                            <tr>
                                                <td>
                                                    <strong>{{ $el->school_name }}</strong><br>
                                                    <small class="text-muted">{{ $el->title }}</small>
                                                </td>
                                                <td><span class="badge badge-info">{{ $el->package->name ?? '-' }}</span></td>
                                                <td><code>{{ $el->panitia_token }}</code></td>
                                                <td>{{ $el->candidates_count }} / {{ $el->package->max_candidates ?? 4 }}</td>
                                                <td>{{ $el->voter_tokens_count }} / {{ $el->package->max_voters ?? 10 }}</td>
                                                <td class="font-weight-bold text-success">{{ $el->votes_count }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @else
            <!-- ================= PANITIA DASHBOARD ================= -->
            @if (!$election)
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card border-primary">
                            <div class="card-body text-center py-5">
                                <i class="mdi mdi-lock-open-outline display-4 text-primary"></i>
                                <h3 class="mt-3 font-weight-bold">Belum Ada Paket Aktif</h3>
                                <p class="text-muted mb-4">
                                    Pilih <strong>Paket A (Basic)</strong> atau <strong>Paket B (Pro)</strong> dan selesaikan pembayaran <strong>QRIS</strong> untuk membuka fitur kelola paslon, generate token 1x pakai, dan pantauan hasil real-time.
                                </p>
                                <div class="d-flex justify-content-center flex-wrap" style="gap:12px;">
                                    @foreach ($packages as $pkg)
                                        <a href="{{ route('paket.show', $pkg->slug) }}" class="btn btn-{{ $pkg->is_featured ? 'primary' : 'outline-primary' }}">
                                            Pilih {{ $pkg->name }} ({{ $pkg->formattedPrice() }})
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                @php
                    $maxCandidates = $election->package->max_candidates ?? 4;
                    $maxVoters = $election->package->max_voters ?? 10;
                    $candPct = min(100, round(($candidateCount / max(1, $maxCandidates)) * 100));
                    $tokenPct = min(100, round(($totalTokens / max(1, $maxVoters)) * 100));
                    $anyQuotaFull = ($candidateCount >= $maxCandidates) || ($totalTokens >= $maxVoters);
                    $isPaketA = ($election->package->slug ?? '') === 'paket-a';
                @endphp

                <!-- Banner Paket Aktif & Token Panitia -->
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap:10px;">
                                    <div>
                                        <span class="badge badge-primary px-2 py-1 mb-1">{{ $election->package->name ?? 'Paket Aktif' }}</span>
                                        <h4 class="mb-0 font-weight-bold">{{ $election->school_name }} — {{ $election->title }}</h4>
                                    </div>
                                    @if ($isPaketA)
                                        <a href="{{ route('paket.show', 'paket-b') }}" class="btn btn-sm btn-danger">
                                            <i class="mdi mdi-arrow-up-bold-circle-outline mr-1"></i> Upgrade ke Paket B (20 Pemilih / 6 Paslon)
                                        </a>
                                    @endif
                                </div>

                                @if ($anyQuotaFull && $isPaketA)
                                    <div class="alert alert-warning py-2 px-3 mb-3">
                                        <strong>Batas Paket A tercapai!</strong> Kuota paslon atau token pemilih sudah penuh. Klik <strong>Upgrade ke Paket B</strong> untuk menambah kapasitas hingga 20 pemilih &amp; 6 paslon.
                                    </div>
                                @endif

                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <div class="d-flex justify-content-between small mb-1">
                                            <span>Kuota Pasangan Calon</span>
                                            <strong>{{ $candidateCount }} / {{ $maxCandidates }} Paslon</strong>
                                        </div>
                                        <div class="progress" style="height:8px;">
                                            <div class="progress-bar bg-{{ $candidateCount >= $maxCandidates ? 'danger' : 'primary' }}" style="width: {{ $candPct }}%"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="d-flex justify-content-between small mb-1">
                                            <span>Kuota Token Peserta (1x Pakai)</span>
                                            <strong>{{ $totalTokens }} / {{ $maxVoters }} Pemilih</strong>
                                        </div>
                                        <div class="progress" style="height:8px;">
                                            <div class="progress-bar bg-{{ $totalTokens >= $maxVoters ? 'danger' : 'success' }}" style="width: {{ $tokenPct }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h6 class="text-white-50 text-uppercase mt-0">Token Panitia (Berkali-kali Pakai)</h6>
                                <div class="d-flex align-items-center justify-content-between mt-3 mb-2">
                                    <code id="panitia-token-text" class="bg-white text-primary px-3 py-2 rounded font-weight-bold" style="font-size:16px; letter-spacing:.08em;">{{ $election->panitia_token }}</code>
                                    <button type="button" class="btn btn-light btn-sm" onclick="navigator.clipboard.writeText(document.getElementById('panitia-token-text').innerText); alert('Token Panitia disalin!');">
                                        <i class="mdi mdi-content-copy"></i> Salin
                                    </button>
                                </div>
                                <small class="text-white-50">Gunakan di halaman Masuk Peserta untuk pratinjau bilik suara tanpa mengurangi kuota suara.</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4 KPI Cards -->
                <div class="row">
                    <div class="col-md-6 col-xl-3">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="text-muted text-uppercase mt-0">Total Suara Masuk</h6>
                                <h2 class="mb-0 mt-2 font-weight-bold text-primary">{{ $totalVotes }}</h2>
                                <small class="text-muted">Suara sah terekam</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="text-muted text-uppercase mt-0">Token Terpakai</h6>
                                <h2 class="mb-0 mt-2 font-weight-bold text-success">{{ $usedTokens }} / {{ $totalTokens }}</h2>
                                <small class="text-muted">Token peserta 1x pakai</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="text-muted text-uppercase mt-0">Belum Memilih</h6>
                                <h2 class="mb-0 mt-2 font-weight-bold text-warning">{{ max(0, $totalTokens - $usedTokens) }}</h2>
                                <small class="text-muted">Token masih aktif</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="text-muted text-uppercase mt-0">Partisipasi</h6>
                                <h2 class="mb-0 mt-2 font-weight-bold text-info">{{ $participationRate }}%</h2>
                                <small class="text-muted">Dari total token dibuat</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hasil Real-Time Eksklusif Panitia -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4" style="gap:10px;">
                                    <div>
                                        <h4 class="card-title mb-1">Perolehan Suara Real-Time (Eksklusif Panitia)</h4>
                                        <p class="card-subtitle mb-0">Peserta tidak dapat melihat angka ini — halaman <code>/hasil</code> peserta tetap terkunci.</p>
                                    </div>
                                    <div class="d-flex" style="gap:8px;">
                                        <a href="{{ route('admin.paslon.index') }}" class="btn btn-sm btn-outline-primary">Kelola Paslon</a>
                                        <a href="{{ route('admin.tokens.index') }}" class="btn btn-sm btn-primary">Kelola Token Peserta</a>
                                    </div>
                                </div>

                                @forelse ($results as $rank => $paslon)
                                    <div class="mb-3 p-3 border rounded">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div>
                                                <span class="badge badge-{{ $rank === 0 ? 'danger' : 'primary' }} mr-2">Paslon #{{ $paslon->number }}</span>
                                                <strong>{{ $paslon->chairman_name }} &amp; {{ $paslon->vice_name }}</strong>
                                                <small class="text-muted ml-2">({{ $paslon->chairman_class }} &bull; {{ $paslon->vice_class }})</small>
                                            </div>
                                            <div>
                                                <strong class="text-primary">{{ $paslon->votes_count }} Suara</strong>
                                                <span class="text-muted ml-1">({{ $paslon->percentage }}%)</span>
                                            </div>
                                        </div>
                                        <div class="progress" style="height: 12px;">
                                            <div class="progress-bar bg-{{ $rank === 0 ? 'danger' : 'primary' }}" style="width: {{ $paslon->percentage }}%;"></div>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-muted text-center py-3 mb-0">Belum ada pasangan calon terdaftar.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endif

    </div>
</div>
@endsection
