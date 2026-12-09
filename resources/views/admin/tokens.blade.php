@extends('admin.layouts.app')

@section('title', 'Kelola Token Peserta — E-Voting OSIS')
@section('page_title', 'Token Peserta & Panitia')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <strong>Berhasil!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <strong>Perhatian!</strong> {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif

        @if (auth()->user()->isSuperAdmin() && $elections->count() > 1)
            <div class="card mb-3">
                <div class="card-body py-3">
                    <form method="GET" action="{{ route('admin.tokens.index') }}" class="form-inline">
                        <label class="mr-2 font-weight-bold">Pilih Sekolah / Pemilihan:</label>
                        <select name="election_id" class="form-control form-control-sm" onchange="this.form.submit()">
                            @foreach ($elections as $el)
                                <option value="{{ $el->id }}" {{ ($election && $election->id === $el->id) ? 'selected' : '' }}>
                                    {{ $el->school_name }} ({{ $el->package->name ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>
        @endif

        @if (!$election)
            <div class="card">
                <div class="card-body text-center py-5">
                    <h4>Belum Ada Pemilihan Aktif</h4>
                    <p class="text-muted">Aktifkan Paket A atau Paket B terlebih dahulu untuk mulai men-generate token peserta.</p>
                    <a href="{{ route('Home') }}#paket-langganan" class="btn btn-primary">Pilih Paket Langganan</a>
                </div>
            </div>
        @else
            <div class="row">
                <!-- Token Panitia (Berkali-kali Pakai) -->
                <div class="col-lg-5 mb-4">
                    <div class="card h-100 border-primary">
                        <div class="card-body">
                            <span class="badge badge-primary mb-2">Akses Berkali-kali Pakai</span>
                            <h5 class="card-title mb-2">Token Panitia</h5>
                            <p class="text-muted small">Gunakan token ini di halaman <code>/masuk-peserta</code> untuk meninjau daftar paslon dan mencoba bilik suara tanpa mengurangi kuota suara siswa.</p>

                            <div class="p-3 bg-light rounded border text-center mb-3">
                                <code id="kode-token-panitia" style="font-size:22px; font-weight:800; letter-spacing:.1em; color:#002691;">{{ $election->panitia_token }}</code>
                            </div>

                            <div class="d-flex justify-content-between" style="gap:8px;">
                                <button type="button" class="btn btn-outline-primary btn-sm flex-fill" onclick="navigator.clipboard.writeText(document.getElementById('kode-token-panitia').innerText); alert('Token Panitia disalin!');">
                                    <i class="mdi mdi-content-copy mr-1"></i> Salin Token
                                </button>
                                <form action="{{ route('admin.tokens.panitia.regenerate') }}" method="POST" onsubmit="return confirm('Buat ulang Token Panitia yang baru?')">
                                    @csrf
                                    <input type="hidden" name="election_id" value="{{ $election->id }}">
                                    <button type="submit" class="btn btn-outline-secondary btn-sm">
                                        <i class="mdi mdi-refresh mr-1"></i> Acak Ulang
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kuota & Generator Token Peserta (1x Pakai) -->
                <div class="col-lg-7 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="card-title mb-0">Kuota Token Peserta (1x Pakai)</h5>
                                <span class="badge badge-{{ $quotaReached ? 'danger' : 'success' }} px-2 py-1">
                                    {{ $tokens->count() }} / {{ $maxVoters }} Pemilih (Sisa: {{ $remainingSlots }})
                                </span>
                            </div>

                            @if ($quotaReached)
                                <div class="alert alert-warning mb-0 mt-3">
                                    <strong>Batas {{ $election->package->name ?? 'Paket' }} tercapai ({{ $maxVoters }}/{{ $maxVoters }} Pemilih)!</strong>
                                    Hapus token yang belum terpakai atau upgrade ke Paket B untuk menambah kapasitas hingga 20 pemilih.
                                    @if (($election->package->slug ?? '') === 'paket-a')
                                        <div class="mt-2">
                                            <a href="{{ route('paket.show', 'paket-b') }}" class="btn btn-danger btn-sm">
                                                <i class="mdi mdi-arrow-up-bold-circle mr-1"></i> Upgrade ke Paket B
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <!-- Generate Massal -->
                                <form action="{{ route('admin.tokens.batch') }}" method="POST" class="border rounded p-3 mb-3 bg-light">
                                    @csrf
                                    <input type="hidden" name="election_id" value="{{ $election->id }}">
                                    <h6 class="font-weight-bold mb-2">Generate Token Massal</h6>
                                    <div class="form-row align-items-end">
                                        <div class="form-group col-md-3 mb-0">
                                            <label class="small">Jumlah (maks {{ $remainingSlots }})</label>
                                            <input type="number" name="count" class="form-control form-control-sm" min="1" max="{{ $remainingSlots }}" value="{{ min(5, $remainingSlots) }}" required>
                                        </div>
                                        <div class="form-group col-md-3 mb-0">
                                            <label class="small">Prefix</label>
                                            <input type="text" name="prefix" class="form-control form-control-sm" value="OSIS-">
                                        </div>
                                        <div class="form-group col-md-3 mb-0">
                                            <label class="small">Kelas Default</label>
                                            <input type="text" name="kelas_default" class="form-control form-control-sm" value="XI IPA">
                                        </div>
                                        <div class="form-group col-md-3 mb-0">
                                            <button type="submit" class="btn btn-primary btn-sm btn-block">Generate</button>
                                        </div>
                                    </div>
                                </form>

                                <!-- Tambah 1 Token Manual -->
                                <form action="{{ route('admin.tokens.single') }}" method="POST" class="border rounded p-3">
                                    @csrf
                                    <input type="hidden" name="election_id" value="{{ $election->id }}">
                                    <h6 class="font-weight-bold mb-2">Tambah 1 Token Siswa</h6>
                                    <div class="form-row align-items-end">
                                        <div class="form-group col-md-4 mb-0">
                                            <label class="small">Nama Siswa</label>
                                            <input type="text" name="student_name" class="form-control form-control-sm" placeholder="Contoh: Andi Wijaya">
                                        </div>
                                        <div class="form-group col-md-3 mb-0">
                                            <label class="small">Kelas</label>
                                            <input type="text" name="kelas" class="form-control form-control-sm" placeholder="X IPA 1">
                                        </div>
                                        <div class="form-group col-md-3 mb-0">
                                            <label class="small">Kode (opsional)</label>
                                            <input type="text" name="custom_token" class="form-control form-control-sm" placeholder="Otomatis">
                                        </div>
                                        <div class="form-group col-md-2 mb-0">
                                            <button type="submit" class="btn btn-success btn-sm btn-block">Tambah</button>
                                        </div>
                                    </div>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Daftar Token Peserta -->
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap:10px;">
                        <h4 class="card-title mb-0">Daftar Token Peserta ({{ $tokens->count() }} Token)</h4>
                        <a href="{{ route('admin.tokens.export', ['election_id' => $election->id]) }}" class="btn btn-sm btn-outline-success">
                            <i class="mdi mdi-file-excel mr-1"></i> Export CSV Token
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-centered mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Kode Token (1x Pakai)</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Status</th>
                                    <th>Waktu Memilih</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($tokens as $idx => $t)
                                    <tr>
                                        <td>{{ $idx + 1 }}</td>
                                        <td>
                                            <code class="font-weight-bold" style="font-size:14px;">{{ $t->token }}</code>
                                        </td>
                                        <td>{{ $t->student_name ?: '-' }}</td>
                                        <td>{{ $t->kelas ?: '-' }}</td>
                                        <td>
                                            @if ($t->is_used)
                                                <span class="badge badge-success">Sudah Memilih (Terkunci)</span>
                                            @else
                                                <span class="badge badge-warning">Belum Dipakai</span>
                                            @endif
                                        </td>
                                        <td>{{ $t->used_at ? $t->used_at->format('d M Y H:i') : '-' }}</td>
                                        <td>
                                            @if (!$t->is_used)
                                                <form action="{{ route('admin.tokens.destroy', $t) }}" method="POST" onsubmit="return confirm('Hapus token {{ $t->token }}?')" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-xs btn-outline-danger">Hapus</button>
                                                </form>
                                            @else
                                                <span class="text-muted small">Terkunci</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada token peserta.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

    </div>
</div>
@endsection
