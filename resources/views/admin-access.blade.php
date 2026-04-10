@extends('layouts.app')

@section('content')
<div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
    <div class="row w-100 justify-content-center">
        <div class="col-12 col-md-10 col-lg-7 col-xl-6">
            <div class="card gacoan-card border-0 overflow-hidden">
                <div class="text-center py-5 px-4 gacoan-hero">
                    <div class="small fw-semibold gacoan-section-label text-white-50 mb-2">Area Kasir</div>
                    <h2 class="fw-bold mb-2">Akses Admin</h2>
                    <p class="mb-0 text-white-50">Masukkan kode rahasia untuk masuk ke area pengelolaan outlet.</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="mx-auto mb-3 gacoan-logo-badge">
                            <span class="fw-bold" style="color: #ffffff; font-size: 1rem;">🔐</span>
                        </div>
                        <h5 class="fw-semibold mb-1 gacoan-text-secondary">Verifikasi Kode</h5>
                        <p class="text-muted mb-0">Masukkan kode rahasia yang telah diberikan.</p>
                    </div>

                    <form method="POST" action="{{ route('admin.verify') }}">
                        @csrf

                        <div class="mb-4 form-floating">
                            <input id="code" type="password" class="form-control form-control-lg @error('code') is-invalid @enderror" name="code" required autofocus placeholder="Kode Rahasia">
                            <label for="code">Kode Rahasia</label>
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary btn-lg fw-semibold">Verifikasi</button>
                        </div>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top">
                        <a href="{{ route('customer.login') }}" class="gacoan-link fw-semibold">Kembali ke Login Pelanggan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
