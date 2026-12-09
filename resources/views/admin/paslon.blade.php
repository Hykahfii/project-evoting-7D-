@extends('admin.layouts.app')

@section('title', 'Kelola Pasangan Calon — E-Voting OSIS')
@section('page_title', 'Kelola Pasangan Calon')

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
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 pl-3">
                    @foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                </ul>
            </div>
        @endif

        @if (auth()->user()->isSuperAdmin() && $elections->count() > 1)
            <div class="card mb-3">
                <div class="card-body py-3">
                    <form method="GET" action="{{ route('admin.paslon.index') }}" class="form-inline">
                        <label class="mr-2 font-weight-bold">Pilih Sekolah / Pemilihan:</label>
                        <select name="election_id" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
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
                    <p class="text-muted">Aktifkan Paket A atau Paket B terlebih dahulu untuk mulai menambahkan pasangan calon.</p>
                    <a href="{{ route('Home') }}#paket-langganan" class="btn btn-primary">Pilih Paket Langganan</a>
                </div>
            </div>
        @else
            <!-- Quota Status Bar -->
            <div class="card mb-4">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center" style="gap:12px;">
                    <div>
                        <span class="badge badge-info mb-1">{{ $election->package->name ?? 'Paket Aktif' }}</span>
                        <h5 class="mb-0 font-weight-bold">
                            Kuota Paslon: {{ $candidates->count() }} / {{ $maxCandidates }} Paslon
                        </h5>
                        <small class="text-muted">{{ $election->school_name }} &bull; {{ $election->title }}</small>
                    </div>
                    <div class="d-flex flex-wrap" style="gap:8px;">
                        @if ($quotaReached)
                            <span class="badge badge-danger p-2 d-flex align-items-center">Batas {{ $election->package->name ?? 'Paket' }} Tercapai</span>
                            @if (($election->package->slug ?? '') === 'paket-a')
                                <a href="{{ route('paket.show', 'paket-b') }}" class="btn btn-danger btn-sm">
                                    <i class="mdi mdi-arrow-up-bold-circle mr-1"></i> Upgrade ke Paket B (Maks. 6 Paslon)
                                </a>
                            @endif
                        @else
                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambahPaslon">
                                <i class="mdi mdi-plus-circle mr-1"></i> Tambah Paslon Baru
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Grid Kartu Paslon -->
            <div class="row">
                @forelse ($candidates as $paslon)
                    <div class="col-lg-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="badge badge-primary px-3 py-1" style="font-size:13px;">Paslon #{{ $paslon->number }}</span>
                                    <span class="badge badge-soft-success">{{ $paslon->votes_count }} Suara</span>
                                </div>

                                <div class="row text-center mb-3">
                                    <div class="col-6 border-right">
                                        <img src="{{ asset('landing/img/' . $paslon->chairman_photo) }}" alt="{{ $paslon->chairman_name }}"
                                             class="rounded-circle mb-2" style="width:82px; height:82px; object-fit:cover; border:3px solid #eef2f7;">
                                        <h6 class="mb-0 font-weight-bold">{{ $paslon->chairman_name }}</h6>
                                        <small class="text-muted">Calon Ketua &bull; {{ $paslon->chairman_class }}</small>
                                    </div>
                                    <div class="col-6">
                                        <img src="{{ asset('landing/img/' . $paslon->vice_photo) }}" alt="{{ $paslon->vice_name }}"
                                             class="rounded-circle mb-2" style="width:82px; height:82px; object-fit:cover; border:3px solid #eef2f7;">
                                        <h6 class="mb-0 font-weight-bold">{{ $paslon->vice_name }}</h6>
                                        <small class="text-muted">Calon Wakil &bull; {{ $paslon->vice_class }}</small>
                                    </div>
                                </div>

                                @if ($paslon->motto)
                                    <p class="text-center text-primary font-italic small mb-2">&ldquo;{{ $paslon->motto }}&rdquo;</p>
                                @endif

                                <p class="small text-muted mb-3">
                                    <strong>Visi:</strong> {{ \Illuminate\Support\Str::limit($paslon->vision ?: 'Belum diisi', 140) }}
                                </p>

                                <div class="d-flex justify-content-end" style="gap:8px;">
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-toggle="modal" data-target="#modalEditPaslon{{ $paslon->id }}">
                                        <i class="mdi mdi-pencil"></i> Edit
                                    </button>
                                    <form action="{{ route('admin.paslon.destroy', $paslon) }}" method="POST" onsubmit="return confirm('Hapus Paslon #{{ $paslon->number }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="mdi mdi-delete"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Edit Paslon -->
                    <div class="modal fade" id="modalEditPaslon{{ $paslon->id }}" tabindex="-1" role="dialog">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                                <form action="{{ route('admin.paslon.update', $paslon) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Paslon #{{ $paslon->number }}</h5>
                                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-row">
                                            <div class="form-group col-md-3">
                                                <label>Nomor Urut</label>
                                                <input type="text" name="number" class="form-control" value="{{ $paslon->number }}" required>
                                            </div>
                                            <div class="form-group col-md-9">
                                                <label>Motto</label>
                                                <input type="text" name="motto" class="form-control" value="{{ $paslon->motto }}">
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label>Nama Calon Ketua</label>
                                                <input type="text" name="chairman_name" class="form-control" value="{{ $paslon->chairman_name }}" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Kelas Calon Ketua</label>
                                                <input type="text" name="chairman_class" class="form-control" value="{{ $paslon->chairman_class }}" required>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label>Foto Ketua (Preset)</label>
                                                <select name="chairman_photo_preset" class="form-control">
                                                    @foreach ($presetPhotos as $ph)
                                                        <option value="{{ $ph }}" {{ $paslon->chairman_photo === $ph ? 'selected' : '' }}>{{ $ph }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Atau Upload Foto Baru Ketua</label>
                                                <input type="file" name="chairman_photo_file" class="form-control-file" accept="image/*">
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label>Nama Calon Wakil Ketua</label>
                                                <input type="text" name="vice_name" class="form-control" value="{{ $paslon->vice_name }}" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Kelas Calon Wakil Ketua</label>
                                                <input type="text" name="vice_class" class="form-control" value="{{ $paslon->vice_class }}" required>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label>Foto Wakil (Preset)</label>
                                                <select name="vice_photo_preset" class="form-control">
                                                    @foreach ($presetPhotos as $ph)
                                                        <option value="{{ $ph }}" {{ $paslon->vice_photo === $ph ? 'selected' : '' }}>{{ $ph }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Atau Upload Foto Baru Wakil</label>
                                                <input type="file" name="vice_photo_file" class="form-control-file" accept="image/*">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Visi</label>
                                            <textarea name="vision" class="form-control" rows="2">{{ $paslon->vision }}</textarea>
                                        </div>
                                        <div class="form-group">
                                            <label>Misi (1 poin per baris)</label>
                                            <textarea name="mission_text" class="form-control" rows="3">{{ implode("\n", $paslon->mission ?? []) }}</textarea>
                                        </div>
                                        <div class="form-group">
                                            <label>Program Kerja Unggulan (1 poin per baris)</label>
                                            <textarea name="program_kerja_text" class="form-control" rows="3">{{ implode("\n", $paslon->program_kerja ?? []) }}</textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="card"><div class="card-body text-center py-4 text-muted">Belum ada pasangan calon. Klik "Tambah Paslon Baru" untuk menambahkan.</div></div>
                    </div>
                @endforelse
            </div>

            <!-- Modal Tambah Paslon -->
            <div class="modal fade" id="modalTambahPaslon" tabindex="-1" role="dialog">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <form action="{{ route('admin.paslon.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="election_id" value="{{ $election->id }}">
                            <div class="modal-header">
                                <h5 class="modal-title">Tambah Pasangan Calon Baru</h5>
                                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                            </div>
                            <div class="modal-body">
                                <div class="form-row">
                                    <div class="form-group col-md-3">
                                        <label>Nomor Urut</label>
                                        <input type="text" name="number" class="form-control" value="{{ str_pad($candidates->count() + 1, 2, '0', STR_PAD_LEFT) }}" required>
                                    </div>
                                    <div class="form-group col-md-9">
                                        <label>Motto</label>
                                        <input type="text" name="motto" class="form-control" placeholder="Contoh: OSIS Bergerak, Prestasi Meningkat">
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>Nama Calon Ketua</label>
                                        <input type="text" name="chairman_name" class="form-control" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Kelas Calon Ketua</label>
                                        <input type="text" name="chairman_class" class="form-control" placeholder="XI IPA 1" required>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>Foto Ketua (Preset)</label>
                                        <select name="chairman_photo_preset" class="form-control">
                                            @foreach ($presetPhotos as $ph)
                                                <option value="{{ $ph }}">{{ $ph }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Atau Upload Foto Ketua</label>
                                        <input type="file" name="chairman_photo_file" class="form-control-file" accept="image/*">
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>Nama Calon Wakil Ketua</label>
                                        <input type="text" name="vice_name" class="form-control" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Kelas Calon Wakil Ketua</label>
                                        <input type="text" name="vice_class" class="form-control" placeholder="XI IPS 2" required>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>Foto Wakil (Preset)</label>
                                        <select name="vice_photo_preset" class="form-control">
                                            @foreach ($presetPhotos as $ph)
                                                <option value="{{ $ph }}" {{ $ph === 'paslon5.jpg' ? 'selected' : '' }}>{{ $ph }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Atau Upload Foto Wakil</label>
                                        <input type="file" name="vice_photo_file" class="form-control-file" accept="image/*">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Visi</label>
                                    <textarea name="vision" class="form-control" rows="2"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Misi (1 poin per baris)</label>
                                    <textarea name="mission_text" class="form-control" rows="3"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Program Kerja Unggulan (1 poin per baris)</label>
                                    <textarea name="program_kerja_text" class="form-control" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Simpan Paslon</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif

    </div>
</div>
@endsection
