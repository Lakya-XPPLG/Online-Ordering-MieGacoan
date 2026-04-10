@extends('layouts.app')

@section('content')
<div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
    <div class="row w-100 justify-content-center">
        <div class="col-12 col-md-10 col-lg-7 col-xl-6">
            <div class="card gacoan-card border-0 overflow-hidden">
                <div class="text-center py-5 px-4 gacoan-hero">
                    <div class="small fw-semibold gacoan-section-label text-white-50 mb-2">Setup Admin</div>
                    <h2 class="fw-bold mb-2">Buat Akun</h2>
                    <p class="mb-0 text-white-50">Daftar dan siapkan akun pengelola untuk outlet Anda.</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="mx-auto mb-3 gacoan-logo-badge">
                            <span class="fw-bold" style="color: #ffffff; font-size: 1rem;">Gacoan</span>
                        </div>
                        <h5 class="fw-semibold mb-1 gacoan-text-secondary">Register</h5>
                        <p class="text-muted mb-0">Isi data Anda untuk membuat akun baru.</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3 form-floating">
                            <input id="name" type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="Nama">
                            <label for="name">Name</label>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3 form-floating">
                            <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="Email">
                            <label for="email">Email Address</label>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3 form-floating">
                            <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Password">
                            <label for="password">Password</label>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4 form-floating">
                            <input id="password-confirm" type="password" class="form-control form-control-lg" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm Password">
                            <label for="password-confirm">Confirm Password</label>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg fw-semibold">{{ __('Register') }}</button>
                        </div>
                    </form>
                </div>

                <div class="card-footer bg-light text-center">
                    <div class="mb-2">
                        <span class="text-muted">Sudah punya akun admin?</span>
                        <a href="{{ route('login') }}" class="gacoan-link fw-semibold ms-1">Login</a>
                    </div>
                    <div>
                        <span class="text-muted">Login sebagai pelanggan?</span>
                        <a href="{{ url('/') }}" class="gacoan-link fw-semibold ms-1">Login Customer</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
