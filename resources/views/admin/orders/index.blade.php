@extends('layouts.app')

@section('content')
<div class="container-fluid my-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="gacoan-page-title">Daftar Pesanan</h2>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-primary">Kembali ke Menu</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card gacoan-card mb-4 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-3" id="orderFiltersForm">
                <div class="col-md-4">
                    <label class="form-label">Cari Pesanan</label>
                    <input type="text" name="search" id="orderSearchInput" class="form-control" value="{{ request('search') }}" placeholder="Cari ID, meja, pelanggan, atau menu">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Status Pembayaran</label>
                    <select name="status" class="form-select order-filter-field">
                        <option value="">Semua Status</option>
                        <option value="belum_bayar" {{ request('status') === 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                        <option value="sudah_bayar" {{ request('status') === 'sudah_bayar' ? 'selected' : '' }}>Sudah Bayar</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Metode Pembayaran</label>
                    <select name="metode" class="form-select order-filter-field">
                        <option value="">Semua Metode</option>
                        <option value="cash" {{ request('metode') === 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="qris" {{ request('metode') === 'qris' ? 'selected' : '' }}>QRIS</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="date_from" class="form-control order-filter-field" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Ke Tanggal</label>
                    <input type="date" name="date_to" class="form-control order-filter-field" value="{{ request('date_to') }}">
                </div>
            </form>
        </div>
    </div>

    <div id="ordersListWrapper">
        @include('admin.orders._list', ['orders' => $orders])
    </div>
</div>

<style>
@media (max-width: 767px) {
    .table-responsive-stack thead {
        display: none;
    }

    .table-responsive-stack tbody tr {
        display: block;
        border-bottom: 2px solid #ddd;
        margin-bottom: 15px;
    }

    .table-responsive-stack td {
        display: block;
        text-align: left;
        padding-left: 50%;
        position: relative;
    }

    .table-responsive-stack td[data-label]:before {
        content: attr(data-label);
        position: absolute;
        left: 6px;
        font-weight: bold;
        width: 45%;
        padding-right: 10px;
    }

    .table-responsive-stack td .badge {
        display: inline-block;
    }
}

@media print {
    @page {
        size: 80mm auto;
        margin: 0;
    }
    html, body {
        width: 80mm;
        height: auto;
        margin: 0;
        padding: 0;
        background: #fff;
    }
    body * {
        visibility: hidden;
    }
    .receipt-container,
    .receipt-container * {
        visibility: visible;
    }
    .receipt-container {
        position: static;
        display: block;
        width: 80mm;
        box-sizing: border-box;
        margin: 0;
        padding: 0 4mm;
        border: none;
        box-shadow: none;
        page-break-inside: avoid;
        page-break-after: avoid;
        page-break-before: avoid;
    }
    .receipt-container .modal-header,
    .receipt-container .modal-footer {
        display: none;
    }
    .receipt-container .modal-body {
        padding: 0;
    }
    .receipt-container div,
    .receipt-container p,
    .receipt-container span,
    .receipt-container h6 {
        page-break-inside: avoid;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('orderFiltersForm');
    const searchInput = document.getElementById('orderSearchInput');
    const filterFields = document.querySelectorAll('.order-filter-field');
    const wrapper = document.getElementById('ordersListWrapper');
    let searchTimeout;

    function fetchOrders(url = null) {
        const params = new URLSearchParams(new FormData(form));
        const targetUrl = url || `${form.action}?${params.toString()}`;

        fetch(targetUrl, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            wrapper.innerHTML = data.html;
            window.history.replaceState({}, '', targetUrl);
        })
        .catch(error => console.error('Live search error:', error));
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => fetchOrders(), 300);
    });

    filterFields.forEach(field => {
        field.addEventListener('change', function () {
            fetchOrders();
        });
    });

    wrapper.addEventListener('click', function (event) {
        const paginationLink = event.target.closest('.pagination a');
        if (!paginationLink) {
            return;
        }

        event.preventDefault();
        fetchOrders(paginationLink.href);
    });
});

function bayarDanCetak(orderId) {
    if (!confirm('Tandai pesanan #' + orderId + ' sudah dibayar dan cetak struk?')) {
        return;
    }

    const payButton = document.querySelector(`[data-order-btn-${orderId}]`);
    if (payButton) {
        payButton.disabled = true;
    }

    fetch('{{ route("admin.orders.updatePaymentStatus", ":order") }}'.replace(':order', orderId), {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
        body: JSON.stringify({
            status_pembayaran: 'sudah_bayar'
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const modalEl = document.getElementById('receiptModal' + orderId);
            const modal = modalEl ? bootstrap.Modal.getInstance(modalEl) : null;

            const statusBadge = document.querySelector(`[data-order-status-${orderId}]`);
            if (statusBadge) {
                statusBadge.innerHTML = '<span class="badge bg-success">Sudah Bayar</span>';
            }

            const bayarBtn = document.querySelector(`[data-order-btn-${orderId}]`);
            if (bayarBtn) {
                bayarBtn.disabled = true;
                bayarBtn.remove();
            }

            window.onafterprint = function() {
                if (modal) {
                    modal.hide();
                }
                window.onafterprint = null;
            };

            window.print();
        } else {
            if (payButton) payButton.disabled = false;
            alert('Gagal: ' + (data.message || 'Update status pembayaran gagal'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan: ' + error.message);
    });
}
</script>
@endsection
