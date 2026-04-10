@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card gacoan-card border-0">
                <div class="card-header text-white gacoan-card-header">
                    <h4 class="mb-0">🛒 Checkout Pesanan</h4>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <h5 class="mb-3 gacoan-text-secondary">📋 Ringkasan Pesanan</h5>
                    <div class="table-responsive mb-4">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Menu</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-right">Harga Satuan</th>
                                    <th class="text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cartItems as $item)
                                    <tr>
                                        <td>
                                            <strong>{{ $item['menu']->nama_produk }}</strong><br>
                                            <small class="text-muted">{{ ucfirst($item['menu']->kategori) }}</small>
                                            @if (!empty($item['spice_level']))
                                                <br><small class="text-muted">Level Pedas {{ $item['spice_level'] }}</small>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ $item['jumlah'] }}</td>
                                        <td class="text-right">
                                            Rp {{ number_format($item['menu']->harga, 0, ',', '.') }}
                                        </td>
                                        <td class="text-right">
                                            <strong>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</strong>
                                        </td>
                                    </tr>
                                @endforeach
                                <tr style="border-top: 2px solid var(--gacoan-primary);">
                                    <td colspan="3" class="text-right">
                                        <h5 class="mb-0">Total:</h5>
                                    </td>
                                    <td class="text-right">
                                        <h5 class="mb-0 gacoan-text-primary">
                                            Rp {{ number_format($totalHarga, 0, ',', '.') }}
                                        </h5>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <h5 class="mb-3 gacoan-text-secondary">👤 Informasi Pelanggan</h5>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Nama Pelanggan</label>
                                <div class="form-control-plaintext fw-bold">
                                    @php
                                        $customer = \App\Models\Customer::find(session('customer_id'));
                                        echo $customer ? $customer->name : 'N/A';
                                    @endphp
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Nomor Meja</label>
                                <div class="form-control-plaintext fw-bold">
                                    @php
                                        echo $customer ? 'Meja #' . $customer->table->table_number : 'N/A';
                                    @endphp
                                </div>
                            </div>
                        </div>
                    </div>

                    <h5 class="mb-3 gacoan-text-secondary">💳 Metode Pembayaran</h5>
                    <form action="{{ route('checkout.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="metode_pembayaran" id="cash" value="cash" checked required>
                                <label class="form-check-label" for="cash">
                                    <strong>💵 Cash</strong><br>
                                    <small class="text-muted">Pembayaran dilakukan secara tunai saat pesanan siap</small>
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="metode_pembayaran" id="qris" value="qris" required>
                                <label class="form-check-label" for="qris">
                                    <strong>📱 QRIS</strong><br>
                                    <small class="text-muted">Scan QRIS untuk pembayaran digital</small>
                                </label>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold">
                                ✓ Pesan Sekarang - Rp {{ number_format($totalHarga, 0, ',', '.') }}
                            </button>
                            <a href="{{ url('/menu') }}" class="btn btn-outline-secondary btn-lg fw-bold">
                                ← Kembali ke Menu
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
