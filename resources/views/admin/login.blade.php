<!DOCTYPE html>
<html lang="id">
<head>
    @include('admin.partials.head')
</head>

<body class="bg-primary">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="d-flex align-items-center min-vh-100">
                    <div class="w-100 d-block bg-white shadow-lg rounded my-5">
                        <div class="row">

                            <div class="col-lg-5 d-none d-lg-block bg-login rounded-left"></div>

                            <div class="col-lg-7">
                                <div class="p-5">

                                    <div class="text-center mb-4">
                                        <a href="{{ route('Home') }}" class="d-block">
                                            <img
                                                src="{{ asset('admin/assets/images/logo-dark.png') }}"
                                                alt="E-Voting OSIS"
                                                height="24">
                                        </a>
                                    </div>

                                    <h1 class="h5 mb-1">
                                        Portal E-Voting OSIS
                                    </h1>

                                    <p class="text-muted mb-4">
                                        Login untuk Super Admin dan Panitia menggunakan satu akun akses.
                                    </p>

                                    @if (session('success'))
                                        <div class="alert alert-success">
                                            {{ session('success') }}
                                        </div>
                                    @endif

                                    @if (session('info'))
                                        <div class="alert alert-info">
                                            {{ session('info') }}
                                        </div>
                                    @endif

                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            {{ $errors->first() }}
                                        </div>
                                    @endif

                                    <form
                                        class="user"
                                        action="{{ route('panitia.login.submit') }}"
                                        method="POST">

                                        @csrf

                                        <div class="form-group">
                                            <label for="email">
                                                Email Panitia / Super Admin
                                            </label>

                                            <input
                                                type="email"
                                                id="email"
                                                name="email"
                                                class="form-control form-control-user"
                                                value="{{ old('email') }}"
                                                placeholder="Masukkan email"
                                                autocomplete="username"
                                                required>
                                        </div>

                                        <div class="form-group">
                                            <label for="password">
                                                Password
                                            </label>

                                            <input
                                                type="password"
                                                id="password"
                                                name="password"
                                                class="form-control form-control-user"
                                                placeholder="Masukkan password"
                                                autocomplete="current-password"
                                                required>
                                        </div>

                                        <div class="form-group">
                                            <div class="custom-control custom-checkbox">
                                                <input
                                                    type="checkbox"
                                                    class="custom-control-input"
                                                    id="remember"
                                                    name="remember"
                                                    value="1">

                                                <label
                                                    class="custom-control-label"
                                                    for="remember">
                                                    Ingat saya
                                                </label>
                                            </div>
                                        </div>

                                        <button
                                            type="submit"
                                            class="btn btn-success btn-block">
                                            Masuk
                                        </button>
                                    </form>

                                    <hr>

                                    <div class="text-center">
                                        <p class="text-muted mb-2">
                                            Belum memiliki akun Panitia?
                                        </p>

                                        <a
                                            href="{{ route('panitia.login', ['tab' => 'register']) }}"
                                            class="font-weight-medium">
                                            Daftar sebagai Panitia
                                        </a>
                                    </div>

                                    <div class="text-center mt-3">
                                        <a
                                            href="{{ route('Home') }}"
                                            class="text-muted">
                                            Kembali ke Landing Page
                                        </a>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('admin.partials.scripts')
</body>
</html>
