@extends('admin.layouts.app')

@section('title', 'Edit Paket - DREZOC')
@section('page_title', 'Edit Paket')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- HEADER -->
        <div class="row align-items-center mb-3">
            <div class="col-md-8">
                <h4 class="mb-1">Edit Paket</h4>
                <p class="text-muted mb-0">
                    Perbarui informasi dan pengaturan paket E-Voting.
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

        <!-- ERROR VALIDASI -->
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

        <form action="{{ route('admin.paket.update', $package->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="row">

                <!-- INFORMASI PAKET -->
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
                                       value="{{ old('name', $package->name) }}"
                                       required>
                            </div>

                            <div class="form-group">
                                <label>Slug Paket</label>
                                <input type="text"
                                       name="slug"
                                       class="form-control"
                                       value="{{ old('slug', $package->slug) }}">
                                <small class="text-muted">
                                    Digunakan sebagai alamat URL paket.
                                </small>
                            </div>

                            <div class="form-group">
                                <label>Tagline</label>
                                <input type="text"
                                       name="tagline"
                                       class="form-control"
                                       value="{{ old('tagline', $package->tagline) }}">
                            </div>

                            <div class="form-group">
                                <label>Deskripsi Paket</label>
                                <textarea name="description"
                                          class="form-control"
                                          rows="4">{{ old('description', $package->description) }}</textarea>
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
                                           value="{{ old('price', $package->price) }}"
                                           min="0"
                                           required>
                                </div>

                                <div class="form-group col-md-4">
                                    <label>Maksimal Pemilih <span class="text-danger">*</span></label>
                                    <input type="number"
                                           name="max_voters"
                                           class="form-control"
                                           value="{{ old('max_voters', $package->max_voters) }}"
                                           min="1"
                                           required>
                                </div>

                                <div class="form-group col-md-4">
                                    <label>Maksimal Paslon <span class="text-danger">*</span></label>
                                    <input type="number"
                                           name="max_candidates"
                                           class="form-control"
                                           value="{{ old('max_candidates', $package->max_candidates) }}"
                                           min="1"
                                           required>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- FASILITAS PAKET -->
                    <div class="card">
                        <div class="card-body">

                            <h5 class="card-title mb-1">Fasilitas Paket</h5>
                            <p class="text-muted mb-3">
                                Tambahkan atau hapus fasilitas paket.
                            </p>

                            <div id="features-container">

                                @php
                                    $oldFeatures = old('features', $package->features ?? ['']);
                                @endphp

                                @foreach($oldFeatures as $feature)
                                    <div class="input-group mb-2 feature-row">

                                        <input type="text"
                                               name="features[]"
                                               class="form-control"
                                               value="{{ $feature }}"
                                               placeholder="Masukkan fasilitas paket">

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
                                       {{ old('is_active', $package->is_active) ? 'checked' : '' }}>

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
                                       {{ old('is_featured', $package->is_featured) ? 'checked' : '' }}>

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
                                Perubahan paket akan memengaruhi informasi
                                paket yang ditampilkan kepada pelanggan.
                                Riwayat transaksi yang sudah ada tetap dipertahankan.
                            </p>

                        </div>
                    </div>

                    <!-- TOMBOL SIMPAN -->
                    <div class="card">
                        <div class="card-body">

                            <button type="submit"
                                    class="btn btn-primary btn-block">
                                <i class="mdi mdi-content-save mr-1"></i>
                                Simpan Perubahan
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

    if (!container || !addButton) return;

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
