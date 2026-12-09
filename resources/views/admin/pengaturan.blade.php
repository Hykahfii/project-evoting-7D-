@extends('admin.layouts.app')

@section('title', 'Pengaturan Jadwal — E-Voting OSIS')
@section('page_title', 'Pengaturan Pemilihan')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <strong>Berhasil!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif

        @if (!$election)
            <div class="card">
                <div class="card-body text-center py-5">
                    <h4>Belum Ada Pemilihan Aktif</h4>
                    <a href="{{ route('Home') }}#paket-langganan" class="btn btn-primary mt-2">Pilih Paket Langganan</a>
                </div>
            </div>
        @else
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title mb-3">Informasi &amp; Jadwal Pemilihan</h4>
                            <form action="{{ route('admin.pengaturan.update', $election) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="form-group">
                                    <label>Judul Pemilihan</label>
                                    <input type="text" name="title" class="form-control" value="{{ old('title', $election->title) }}" required>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-8">
                                        <label>Nama Sekolah / Organisasi</label>
                                        <input type="text" name="school_name" class="form-control" value="{{ old('school_name', $election->school_name) }}" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>Periode</label>
                                        <input type="text" name="period" class="form-control" value="{{ old('period', $election->period) }}" required>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>Waktu Mulai Voting</label>
                                        <input type="datetime-local" name="start_time" class="form-control" value="{{ old('start_time', $election->start_time->format('Y-m-d\TH:i')) }}" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Waktu Selesai Voting</label>
                                        <input type="datetime-local" name="end_time" class="form-control" value="{{ old('end_time', $election->end_time->format('Y-m-d\TH:i')) }}" required>
                                    </div>
                                </div>

                                <div class="form-group form-check mb-4">
                                    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" {{ $election->is_active ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Status Pemilihan Aktif (Siswa dapat masuk dengan token)</label>
                                </div>

                                <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>
</div>
@endsection
