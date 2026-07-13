<div class="card gacoan-card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover table-striped mb-0 table-responsive-stack">
            <thead style="background: #ffd0e7;">
                <tr>
                    <th>#ID</th>
                    <th>Meja</th>
                    <th class="d-none d-md-table-cell">Nama Pelanggan</th>
                    <th class="d-none d-lg-table-cell">Pesanan</th>
                    <th>Total Harga</th>
                    <th class="d-none d-md-table-cell">Metode</th>
                    <th>Status</th>
                    <th class="d-none d-lg-table-cell">Kasir</th>
                    <th class="d-none d-md-table-cell">Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td data-label="#ID"><strong>#{{ $order->id }}</strong></td>
                        <td data-label="Meja"><span class="badge bg-info">Meja {{ $order->table->table_number }}</span></td>
                        <td data-label="Nama Pelanggan" class="d-none d-md-table-cell">{{ $order->customer->name }}</td>
                        <td data-label="Pesanan" class="d-none d-lg-table-cell">
                            <small>
                                @php
                                    $items = [];
                                    foreach ($order->items as $item) {
                                        $label = $item->menu->nama_produk . ' (x' . $item->jumlah . ')';
                                        if (!empty($item->spice_level)) {
                                            $label .= ' Lv ' . $item->spice_level;
                                        }
                                        $items[] = $label;
                                    }
                                    echo implode(', ', $items);
                                @endphp
                            </small>
                        </td>
                        <td data-label="Total Harga"><strong class="gacoan-text-secondary">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</strong></td>
                        <td data-label="Metode" class="d-none d-md-table-cell">
                            @if ($order->metode_pembayaran === 'cash')
                                <span class="badge bg-warning text-dark">Cash</span>
                            @else
                                <span class="badge bg-success">QRIS</span>
                            @endif
                        </td>
                        <td data-label="Status" data-order-status-{{ $order->id }}>
                            @if ($order->status_pembayaran === 'belum_bayar')
                                <span class="badge bg-danger">Belum Bayar</span>
                            @else
                                <span class="badge bg-success">Sudah Bayar</span>
                            @endif
                        </td>
                        <td data-label="Kasir" class="d-none d-lg-table-cell">
                            {{ $order->admin ? $order->admin->name : '-' }}
                        </td>
                        <td data-label="Tanggal" class="d-none d-md-table-cell">
                            <small>{{ $order->created_at->format('d/m/Y H:i') }}</small>
                        </td>
                        <td data-label="Aksi">
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#receiptModal{{ $order->id }}" title="Struk">
                                    Struk
                                </button>
                                <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#updatePaymentModal{{ $order->id }}" title="Update Status">
                                    Edit
                                </button>
                                {{-- <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus pesanan ini?')" title="Hapus">
                                        Hapus
                                    </button>
                                </form> --}}
                            </div>
                        </td>
                    </tr>

                    <div class="modal fade" id="receiptModal{{ $order->id }}" tabindex="-1">
                        <div class="modal-dialog modal-sm">
                            <div class="modal-content receipt-container" style="font-family: 'Courier New', monospace; font-size: 12px;">
                                <div class="modal-header" style="background: #ff1f7a; color: white;">
                                    <h5 class="modal-title">Struk Pesanan #{{ $order->id }}</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-3" style="text-align: center;">
                                    <div style="border-bottom: 1px dashed #000; padding-bottom: 10px; margin-bottom: 10px;">
                                        <h6 style="margin: 0; font-weight: bold;">MIE GACOAN</h6>
                                        <small style="color: #666;">Restoran Mie Tradisional</small>
                                    </div>

                                    <div style="text-align: left; border-bottom: 1px dashed #000; padding-bottom: 10px; margin-bottom: 10px;">
                                        <div><strong>No. Pesanan: </strong>#{{ $order->id }}</div>
                                        <div><strong>Tanggal:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</div>
                                        <div><strong>Meja:</strong> {{ $order->table->table_number }}</div>
                                        <div><strong>Nama:</strong> {{ $order->customer->name }}</div>
                                        <div><strong>Pembayaran:</strong> {{ strtoupper($order->metode_pembayaran) }}</div>
                                    </div>

                                    <div style="border-bottom: 1px dashed #000; padding-bottom: 10px; margin-bottom: 10px;">
                                        <div style="display: grid; grid-template-columns: 1fr auto auto; gap: 5px; font-weight: bold;">
                                            <span>ITEM</span>
                                            <span style="text-align: center;">QTY</span>
                                            <span style="text-align: right;">HARGA</span>
                                        </div>
                                        <div style="border-top: 1px dashed #000; padding-top: 5px;">
                                            @foreach ($order->items as $item)
                                                <div style="display: grid; grid-template-columns: 1fr auto auto; gap: 5px; padding: 3px 0;">
                                                    <span>
                                                        {{ $item->menu->nama_produk }}
                                                        @if (!empty($item->spice_level))
                                                            <br><small>Lv {{ $item->spice_level }}</small>
                                                        @endif
                                                    </span>
                                                    <span style="text-align: center;">{{ $item->jumlah }}</span>
                                                    <span style="text-align: right;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div style="border-bottom: 1px dashed #000; padding-bottom: 10px; margin-bottom: 10px;">
                                        <div style="display: grid; grid-template-columns: 1fr auto; gap: 5px; font-weight: bold; font-size: 14px;">
                                            <span>TOTAL:</span>
                                            <span style="text-align: right;">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    <button type="button" class="btn btn-primary" onclick="window.print()">Cetak</button>
                                    @if ($order->status_pembayaran === 'belum_bayar')
                                        <button type="button" class="btn btn-success" data-order-btn-{{ $order->id }} onclick="bayarDanCetak({{ $order->id }})">
                                            Bayar & Cetak
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="updatePaymentModal{{ $order->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header" style="background: #ff1f7a; color: white;">
                                    <h5 class="modal-title">Update Status Pembayaran</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('admin.orders.updatePaymentStatus', $order) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Status Pembayaran</label>
                                            <select name="status_pembayaran" class="form-select" required>
                                                <option value="belum_bayar" {{ $order->status_pembayaran === 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                                                <option value="sudah_bayar" {{ $order->status_pembayaran === 'sudah_bayar' ? 'selected' : '' }}>Sudah Bayar</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-success">Perbarui</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted py-4">
                            <h5>Tidak ada pesanan</h5>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $orders->links() }}
</div>
