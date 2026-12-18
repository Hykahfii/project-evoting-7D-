@extends('admin.layouts.app')

@section('title', 'Tambah Paket - DREZOC')
@section('page_title', 'Tambah Paket')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- HEADER HALAMAN -->
        <div class="row align-items-center mb-3">
            <div class="col-md-8">
                <h4 class="mb-1">Tambah Paket Baru</h4>
                <p class="text-muted mb-0">
                    Tambahkan paket langganan baru untuk layanan E-Voting.
                </p>
            </div>

            <div class="col-md-4 text-md-right mt-3 mt-md-0">
                <a href="{{ route('admin.paket.index') }}"
                   class="btn btn-light">
                    <i class="mdi mdi-arrow-left mr-1"></i>
                    Kembali
                </a>
            </div>
        </div>

        <!-- NOTIFIKASI VALIDASI -->
        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data berikut:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.paket.store') }}" method="POST">
            @csrf

            <div class="row">

                <!-- FORM INFORMASI PAKET -->
                <div class="col-xl-8 col-lg-7">

                    <div class="card">
                        <div class="card-body">

                            <h5 class="card-title mb-1">Informasi Paket</h5>
                            <p class="text-muted mb-4">
                                Informasi dasar paket langganan.
                            </p>

                            <div class="form-group">
                                <label>Nama Paket <span class="text-danger">*</span></label>
                                <input type="text"
                                       name="name"
                                       class="form-control"
                                       value="{{ old('name') }}"
                                       placeholder="Contoh: Paket C - Enterprise"
                                       required>
                            </div>

                            <div class="form-group">
                                <label>Slug Paket</label>
                                <input type="text"
                                       name="slug"
                                       class="form-control"
                                       value="{{ old('slug') }}"
                                       placeholder="Kosongkan untuk dibuat otomatis">
                                <small class="text-muted">
                                    Digunakan sebagai alamat URL paket.
                                </small>
                            </div>

                            <div class="form-group">
                                <label>Tagline</label>
                                <input type="text"
                                       name="tagline"
                                       class="form-control"
                                       value="{{ old('tagline') }}"
                                       placeholder="Contoh: Solusi pemilihan lengkap">
                            </div>

                            <div class="form-group">
                                <label>Deskripsi Paket</label>
                                <textarea name="description"
                                          class="form-control"
                                          rows="4"
                                          placeholder="Jelaskan keunggulan paket...">{{ old('description') }}</textarea>
                            </div>

                        </div>
                    </div>


                    <!-- HARGA DAN KAPASITAS -->
                    <div class="card">
                        <div class="card-body">

                            <h5 class="card-title mb-1">Harga dan Kapasitas</h5>
                            <p class="text-muted mb-4">
                                Atur harga serta batas penggunaan paket.
                            </p>

                            <div class="form-row">

                                <div class="form-group col-md-4">
                                    <label>Harga Paket (Rp) <span class="text-danger">*</span></label>
                                    <input type="number"
                                           name="price"
                                           class="form-control"
                                           value="{{ old('price', 0) }}"
                                           min="0"
                                           required>
                                </div>

                                <div class="form-group col-md-4">
                                    <label>Maksimal Pemilih <span class="text-danger">*</span></label>
                                    <input type="number"
                                           name="max_voters"
                                           class="form-control"
                                           value="{{ old('max_voters', 10) }}"
                                           min="1"
                                           required>
                                </div>

                                <div class="form-group col-md-4">
                                    <label>Maksimal Paslon <span class="text-danger">*</span></label>
                                    <input type="number"
                                           name="max_candidates"
                                           class="form-control"
                                           value="{{ old('max_candidates', 4) }}"
                                           min="1"
                                           required>
                                </div>

                            </div>

                        </div>
                    </div>


                    <!-- FITUR PAKET -->
                    <div class="card">
                        <div class="card-body">

                            <h5 class="card-title mb-1">Fasilitas Paket</h5>
                            <p class="text-muted mb-3">
                                Tambahkan fasilitas yang akan ditampilkan kepada pelanggan.
                            </p>

                            <div id="features-container">

                                @php
                                    $oldFeatures = old('features', ['']);
                                @endphp

                                @foreach($oldFeatures as $feature)
                                    <div class="input-group mb-2 feature-row">

                                        <input type="text"
                                               name="features[]"
                                               class="form-control"
                                               value="{{ $feature }}"
                                               placeholder="Contoh: Dashboard hasil real-time">

                                        <div class="input-group-append">
                                            <button type="button"
                                                    class="btn btn-outline-danger remove-feature">
                                                <i class="mdi mdi-close"></i>
                                            </button>
                                        </div>

                                    </div>
                                @endforeach

                            </div>

                            <button type="button"
                                    class="btn btn-sm btn-outline-primary"
                                    id="add-feature">
                                <i class="mdi mdi-plus mr-1"></i>
                                Tambah Fasilitas
                            </button>

                        </div>
                    </div>

                </div>


                <!-- PENGATURAN PAKET -->
                <div class="col-xl-4 col-lg-5">

                    <div class="card">
                        <div class="card-body">

                            <h5 class="card-title mb-3">Pengaturan Paket</h5>

                            <div class="custom-control custom-switch mb-3">
                                <input type="checkbox"
                                       class="custom-control-input"
                                       id="is_active"
                                       name="is_active"
                                       value="1"
                                       {{ old('is_active', '1') == '1' ? 'checked' : '' }}>

                                <label class="custom-control-label" for="is_active">
                                    Paket Aktif
                                </label>

                                <small class="d-block text-muted mt-1">
                                    Paket aktif dapat dipilih pelanggan.
                                </small>
                            </div>

                            <hr>

                            <div class="custom-control custom-switch mb-3">
                                <input type="checkbox"
                                       class="custom-control-input"
                                       id="is_featured"
                                       name="is_featured"
                                       value="1"
                                       {{ old('is_featured') ? 'checked' : '' }}>

                                <label class="custom-control-label" for="is_featured">
                                    Paket Unggulan
                                </label>

                                <small class="d-block text-muted mt-1">
                                    Tandai paket sebagai rekomendasi.
                                </small>
                            </div>

                        </div>
                    </div>


                    <!-- INFORMASI -->
                    <div class="card">
                        <div class="card-body">

                            <h5 class="card-title mb-2">
                                <i class="mdi mdi-information-outline text-primary mr-1"></i>
                                Informasi
                            </h5>

                            <p class="text-muted mb-0">
                                Pastikan harga dan kapasitas paket sudah benar.
                                Paket yang sudah memiliki transaksi tidak dapat
                                dihapus agar riwayat pelanggan tetap aman.
                            </p>

                        </div>
                    </div>


                    <!-- TOMBOL SIMPAN -->
                    <div class="card">
                        <div class="card-body">

                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="mdi mdi-content-save mr-1"></i>
                                Simpan Paket
                            </button>

                            <a href="{{ route('admin.paket.index') }}"
                               class="btn btn-light btn-block">
                                Batal
                            </a>

                        </div>
                    </div>

                </div>

            </div>
        </form>

    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const container = document.getElementById('features-container');
    const addButton = document.getElementById('add-feature');

    // Pastikan elemen tersedia
    if (!container || !addButton) {
        console.error('Elemen fasilitas tidak ditemukan.');
        return;
    }

    // TAMBAH FASILITAS
    addButton.addEventListener('click', function () {

        const row = document.createElement('div');

        row.className = 'input-group mb-2 feature-row';

        row.innerHTML = `
            <input type="text"
                   name="features[]"
                   class="form-control"
                   placeholder="Masukkan fasilitas paket">

            <div class="input-group-append">
                <button type="button"
                        class="btn btn-outline-danger remove-feature">
                    <i class="mdi mdi-close"></i>
                </button>
            </div>
        `;

        container.appendChild(row);
    });

    // HAPUS FASILITAS
    container.addEventListener('click', function (event) {

        const button = event.target.closest('.remove-feature');

        if (!button) return;

        const row = button.closest('.feature-row');
        const rows = container.querySelectorAll('.feature-row');

        if (rows.length > 1) {
            row.remove();
        } else {
            row.querySelector('input').value = '';
        }

    });

});
</script>
@endpush
