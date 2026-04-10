@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="gacoan-page-title">📄 Detail Pesanan #{{ $order->id }}</h2>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-primary">← Kembali</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card gacoan-card shadow-sm mb-4">
                <div class="card-header gacoan-card-header">
                    <h5 class="mb-0">ℹ️ Informasi Pesanan</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Nomor Pesanan</label>
                            <p class="fw-bold">#{{ $order->id }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Tanggal & Waktu</label>
                            <p class="fw-bold">{{ $order->created_at->format('d/m/Y H:i:s') }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Status Pembayaran</label>
                            <p>
                                @if ($order->status_pembayaran === 'belum_bayar')
                                    <span class="badge bg-danger fs-6">❌ Belum Bayar</span>
                                @else
                                    <span class="badge bg-success fs-6">✓ Sudah Bayar</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Metode Pembayaran</label>
                            <p>
                                @if ($order->metode_pembayaran === 'cash')
                                    <span class="badge bg-warning text-dark fs-6">💵 Cash</span>
                                @else
                                    <span class="badge bg-info fs-6">📱 QRIS</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card gacoan-card shadow-sm mb-4">
                <div class="card-header gacoan-card-header">
                    <h5 class="mb-0">👤 Informasi Pelanggan</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Nama Pelanggan</label>
                            <p class="fw-bold">{{ $order->customer->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Nomor Meja</label>
                            <p class="fw-bold">Meja #{{ $order->table->table_number }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card gacoan-card shadow-sm mb-4">
                <div class="card-header gacoan-card-header">
                    <h5 class="mb-0">🛒 Pesanan</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Menu</th>
                                <th class="text-center">Qty</th>
                                <th class="text-right">Harga Satuan</th>
                                <th class="text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>
                                        <strong>{{ $item->menu->nama_produk }}</strong><br>
                                        <small class="text-muted">{{ ucfirst($item->menu->kategori) }}</small>
                                        @if (!empty($item->spice_level))
                                            <br><small class="text-muted">Level Pedas {{ $item->spice_level }}</small>
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $item->jumlah }}</td>
                                    <td class="text-right">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                    <td class="text-right"><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></td>
                                </tr>
                            @endforeach
                            <tr style="border-top: 2px solid var(--gacoan-primary);">
                                <td colspan="3" class="text-right">
                                    <h5 class="mb-0">Total:</h5>
                                </td>
                                <td class="text-right">
                                    <h5 class="mb-0 gacoan-text-secondary">
                                        Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                    </h5>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card gacoan-card shadow-sm mb-4">
                <div class="card-header gacoan-card-header">
                    <h5 class="mb-0">👨‍💼 Informasi Kasir</h5>
                </div>
                <div class="card-body">
                    @if ($order->admin)
                        <p><strong>Nama Kasir:</strong> {{ $order->admin->name }}</p>
                        <p><strong>Email:</strong> {{ $order->admin->email }}</p>
                    @else
                        <p class="text-muted">-</p>
                    @endif
                </div>
            </div>

            <div class="card gacoan-card shadow-sm">
                <div class="card-header gacoan-card-header">
                    <h5 class="mb-0">⚙️ Aksi</h5>
                </div>
                <div class="card-body">
                    @if ($order->status_pembayaran === 'belum_bayar')
                        <button type="button" class="btn btn-success w-100 mb-2" data-bs-toggle="modal" data-bs-target="#confirmPaymentModal">
                            ✓ Konfirmasi Pembayaran
                        </button>
                    @else
                        <button type="button" class="btn btn-warning w-100 mb-2" data-bs-toggle="modal" data-bs-target="#undoPaymentModal">
                            ↩️ Batalkan Pembayaran
                        </button>
                    @endif

                    <form action="{{ route('admin.orders.destroy', $order) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Yakin hapus pesanan ini? Stok akan dikembalikan.')">
                            🗑️ Hapus Pesanan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="confirmPaymentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header gacoan-card-header">
                    <h5 class="modal-title">Konfirmasi Pembayaran</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.orders.updatePaymentStatus', $order) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <p>Tandai pesanan ini sebagai sudah dibayar?</p>
                        <input type="hidden" name="status_pembayaran" value="sudah_bayar">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Ya, Konfirmasi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="undoPaymentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header gacoan-card-header">
                    <h5 class="modal-title">Batalkan Pembayaran</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.orders.updatePaymentStatus', $order) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <p>Ubah status menjadi belum dibayar?</p>
                        <input type="hidden" name="status_pembayaran" value="belum_bayar">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning">Ya, Batalkan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
