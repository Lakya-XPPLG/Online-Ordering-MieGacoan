@extends('layouts.app')

@section('content')
<div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
    <div class="row w-100 justify-content-center">
        <div class="col-12 col-md-10 col-lg-7 col-xl-6">
            <div class="card gacoan-card border-0 overflow-hidden">
                <div class="text-center py-5 px-4 gacoan-hero">
                    <div class="small fw-semibold gacoan-section-label text-white-50 mb-2">Rasa Pedas Juara</div>
                    <h2 class="fw-bold mb-2">Selamat Datang</h2>
                    <p class="mb-0 text-white-50">Masuk dari meja Anda dan mulai pesan mie, dimsum, dan minuman favorit.</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="mx-auto mb-3 gacoan-logo-badge">
                            <span class="fw-bold" style="color: #ffffff; font-size: 1rem;">Gacoan</span>
                        </div>
                        <h5 class="fw-semibold mb-1 gacoan-text-secondary">Login Meja</h5>
                        <p class="text-muted mb-0">Masukkan informasi Anda untuk mulai order tanpa antre.</p>
                    </div>

                    <form method="POST" action="{{ route('customer.store') }}">
                        @csrf

                        <div class="mb-3 form-floating">
                            <input id="table_number" type="number" class="form-control form-control-lg @error('table_number') is-invalid @enderror" name="table_number" value="{{ old('table_number') }}" required autofocus placeholder="Nomor Meja">
                            <label for="table_number">Nomor Meja</label>
                            @error('table_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4 form-floating">
                            <input id="name" type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required placeholder="Nama Anda">
                            <label for="name">Nama Anda</label>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary btn-lg fw-semibold">Masuk</button>
                        </div>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top">
                        <p class="text-muted mb-0">Admin?</p>
                        <a href="{{ route('admin.access') }}" class="gacoan-link fw-semibold">Akses Admin</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
