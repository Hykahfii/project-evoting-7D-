@extends('landing.layouts.app')

@section('title', 'Masuk Ruang Pemilihan — Input Token Peserta')

@push('styles')
<style>
    .ev-gate-section {
        min-height: 85vh;
        background: linear-gradient(135deg, #002691 0%, #2c1e6d 55%, #ff007a 100%);
        padding: 155px 0 90px;
        display: flex;
        align-items: center;
    }
    .ev-gate-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 40px 36px;
        box-shadow: 0 24px 60px rgba(0, 15, 60, 0.28);
    }
    .ev-token-input {
        height: 62px;
        font-size: 22px;
        font-weight: 800;
        text-align: center;
        letter-spacing: .12em;
        text-transform: uppercase;
        border: 2px solid #d4dfef;
        border-radius: 12px;
        color: #002691;
    }
    .ev-token-input:focus {
        border-color: #ff007a;
        box-shadow: 0 0 0 4px rgba(255, 0, 122, 0.14);
    }
    .ev-token-rule {
        background: #f5f8ff;
        border-radius: 12px;
        padding: 16px 18px;
        font-size: 13px;
        color: #41516b;
        margin-top: 22px;
    }
</style>
@endpush

@section('content')
<section class="ev-gate-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="ev-gate-card">
                    <div class="text-center mb-4">
                        <span style="display:inline-flex; align-items:center; justify-content:center; width:60px; height:60px; border-radius:16px; background:#fff0f7; color:#ff007a; font-size:26px; margin-bottom:14px;">
                            <i class="fas fa-key"></i>
                        </span>
                        <h2 style="color:#002691; font-weight:800; margin-bottom:6px;">Masuk Ruang Pemilihan</h2>
                        <p style="color:#5b6b84; font-size:14px; margin-bottom:0;">
                            Masukkan <strong>Kode Token</strong> yang dibagikan oleh Panitia OSIS untuk melihat paslon dan menggunakan hak suaramu.
                        </p>
                    </div>

                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    @if (session('info'))
                        <div class="alert alert-info">{{ session('info') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger">{{ $errors->first('token') }}</div>
                    @endif

                    @if ($hasActiveSession)
                        <div class="alert alert-success text-center">
                            Token aktif: <strong>{{ session('active_token_code') }}</strong> ({{ session('voter_name') }}).
                            <div class="mt-2 d-flex justify-content-center flex-wrap" style="gap:8px;">
                                <a href="{{ route('kandidat') }}" class="btn btn-sm" style="padding:10px 18px;">Lanjut ke Paslon</a>
                                <a href="{{ route('bilik-suara') }}" class="btn btn-sm" style="padding:10px 18px; background:#002691;">Ke Bilik Suara</a>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('voter.gate.verify') }}" method="POST">
                        @csrf
                        <div class="form-group mb-4">
                            <label for="token" style="font-size:13px; font-weight:700; color:#142f55; text-transform:uppercase; letter-spacing:.06em;">Kode Token Undangan</label>
                            <input type="text"
                                   id="token"
                                   name="token"
                                   class="form-control ev-token-input"
                                   value="{{ old('token') }}"
                                   placeholder="OSIS-001"
                                   autocomplete="off"
                                   autofocus
                                   required>
                        </div>

                        <button type="submit" class="btn w-100 text-center" style="height:54px;">
                            <i class="fas fa-door-open mr-1"></i> Buka Ruang Pemilihan
                        </button>
                    </form>

                    <div class="ev-token-rule">
                        <div class="mb-2"><i class="fas fa-user-graduate mr-1" style="color:#ff007a;"></i> <strong>Token Peserta:</strong> Hanya berlaku <strong>1x pakai</strong>. Setelah suara dikirim, token otomatis terkunci.</div>
                        <div><i class="fas fa-user-shield mr-1" style="color:#002691;"></i> <strong>Token Panitia:</strong> Dapat dipakai <strong>berkali-kali</strong> untuk pratinjau tanpa mengurangi kuota suara.</div>
                    </div>

                    <div class="text-center mt-4">
                        <a href="{{ route('panitia.login') }}" style="font-size:13px; color:#002691; font-weight:700;">
                            Anda Panitia OSIS? Login dengan Email &amp; Password &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
