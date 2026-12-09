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
                                            <img src="{{ asset('admin/assets/images/logo-dark.png') }}" alt="E-Voting Admin" height="24" />
                                        </a>
                                    </div>
                                    <h1 class="h5 mb-1">Portal Panitia &amp; Super Admin</h1>
                                    <p class="text-muted mb-4">Masuk dengan email dan password untuk mengelola pemilihan OSIS.</p>

                                    @if ($errors->any())
                                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                                    @endif

                                    <form class="user" action="{{ route('panitia.login.submit') }}" method="POST">
                                        @csrf
                                        <div class="form-group">
                                            <input type="email" name="email" class="form-control form-control-user" value="{{ old('email') }}" placeholder="Email Panitia / Admin" required>
                                        </div>
                                        <div class="form-group">
                                            <input type="password" name="password" class="form-control form-control-user" placeholder="Password" required>
                                        </div>
                                        <button type="submit" class="btn btn-success btn-block">Masuk ke Dashboard</button>
                                    </form>

                                    <div class="row mt-4">
                                        <div class="col-12 text-center">
                                            <p class="text-muted mb-1"><a href="{{ route('voter.gate') }}" class="text-primary font-weight-medium">Siswa / Peserta? Masuk dengan Token &rarr;</a></p>
                                            <p class="text-muted mb-0"><a href="{{ route('Home') }}" class="text-muted">Kembali ke Landing Page</a></p>
                                        </div>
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
