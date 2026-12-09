@extends('landing.layouts.app')

@section('title', 'Login Panitia — E-Voting OSIS')

@push('styles')
<style>
    .ev-auth-section {
        min-height: 86vh;
        background: linear-gradient(135deg, #002691 0%, #2c1e6d 55%, #ff007a 100%);
        padding: 155px 0 90px;
        display: flex;
        align-items: center;
    }
    .ev-auth-card {
        background: #fff;
        border-radius: 20px;
        padding: 36px;
        box-shadow: 0 24px 60px rgba(0, 15, 60, 0.28);
    }
    .ev-auth-tabs {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        background: #f1f5fe;
        padding: 6px;
        border-radius: 12px;
        margin-bottom: 26px;
    }
    .ev-auth-tab {
        text-align: center;
        padding: 10px 12px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #5b6b84;
        cursor: pointer;
        border: 0;
        background: transparent;
    }
    .ev-auth-tab.is-active {
        background: #002691;
        color: #fff;
    }
</style>
@endpush

@section('content')
<section class="ev-auth-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8">
                <div class="ev-auth-card">
                    <div class="text-center mb-4">
                        <h2 style="color:#002691; font-weight:800; margin-bottom:6px;">Portal Panitia OSIS</h2>
                        <p style="color:#5b6b84; font-size:14px; margin-bottom:0;">
                            Login untuk membeli/mengelola paket langganan &amp; memantau <strong>Hasil Pemilihan Real-Time</strong>.
                        </p>
                    </div>

                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 pl-3">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="ev-auth-tabs" role="tablist">
                        <button type="button" id="tab-login-btn" class="ev-auth-tab {{ $activeTab !== 'register' ? 'is-active' : '' }}">Masuk Panitia</button>
                        <button type="button" id="tab-register-btn" class="ev-auth-tab {{ $activeTab === 'register' ? 'is-active' : '' }}">Daftar Panitia</button>
                    </div>

                    <!-- Form Login -->
                    <form id="form-login" action="{{ route('panitia.login.submit') }}" method="POST" style="{{ $activeTab === 'register' ? 'display:none;' : '' }}">
                        @csrf
                        <div class="form-group mb-3">
                            <label style="font-size:13px; font-weight:700; color:#142f55;">Email Panitia / Admin</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="panitia@osis.sch.id" required>
                        </div>
                        <div class="form-group mb-3">
                            <label style="font-size:13px; font-weight:700; color:#142f55;">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                        </div>
                        <div class="form-group form-check mb-4">
                            <input type="checkbox" name="remember" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember" style="font-size:13px;">Ingat saya</label>
                        </div>
                        <button type="submit" class="btn w-100 text-center">
                            <i class="fas fa-sign-in-alt mr-1"></i> Masuk sebagai Panitia
                        </button>
                    </form>

                    <!-- Form Register -->
                    <form id="form-register" action="{{ route('panitia.register.submit') }}" method="POST" style="{{ $activeTab !== 'register' ? 'display:none;' : '' }}">
                        @csrf
                        <div class="form-group mb-3">
                            <label style="font-size:13px; font-weight:700; color:#142f55;">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Ketua Panitia OSIS" required>
                        </div>
                        <div class="form-group mb-3">
                            <label style="font-size:13px; font-weight:700; color:#142f55;">Nama Sekolah / Organisasi</label>
                            <input type="text" name="school_name" class="form-control" value="{{ old('school_name') }}" placeholder="Contoh: SMA Nusantara" required>
                        </div>
                        <div class="form-group mb-3">
                            <label style="font-size:13px; font-weight:700; color:#142f55;">Email Panitia</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="panitia@sekolah.sch.id" required>
                        </div>
                        <div class="form-group mb-3">
                            <label style="font-size:13px; font-weight:700; color:#142f55;">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                        </div>
                        <div class="form-group mb-4">
                            <label style="font-size:13px; font-weight:700; color:#142f55;">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                        </div>
                        <button type="submit" class="btn w-100 text-center">
                            <i class="fas fa-user-plus mr-1"></i> Daftar &amp; Pilih Paket
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <a href="{{ route('voter.gate') }}" style="font-size:13px; color:#ff007a; font-weight:700;">
                            Anda Siswa / Peserta? Masuk dengan Kode Token &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    (function () {
        var btnLogin = document.getElementById('tab-login-btn');
        var btnReg = document.getElementById('tab-register-btn');
        var formLogin = document.getElementById('form-login');
        var formReg = document.getElementById('form-register');

        btnLogin.addEventListener('click', function () {
            btnLogin.classList.add('is-active');
            btnReg.classList.remove('is-active');
            formLogin.style.display = '';
            formReg.style.display = 'none';
        });

        btnReg.addEventListener('click', function () {
            btnReg.classList.add('is-active');
            btnLogin.classList.remove('is-active');
            formReg.style.display = '';
            formLogin.style.display = 'none';
        });
    })();
</script>
@endpush
