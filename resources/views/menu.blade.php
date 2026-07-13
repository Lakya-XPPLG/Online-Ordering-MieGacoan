@extends('layouts.app')

@section('content')
<div class="container py-4 pb-6">
    @if(session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif
    <div class="row justify-content-center g-3 mx-auto" id="menuContainer" style="max-width: 1200px;">
        @forelse($menus as $menu)
            <div class="col-6 col-sm-6 col-md-5 mb-4 menu-item"
                 data-menu-id="{{ $menu->id }}"
                 data-menu-name="{{ $menu->nama_produk }}"
                 data-menu-price="{{ (int) $menu->harga }}"
                 data-menu-stock="{{ $menu->stok }}"
                 data-menu-spicy="{{ $menu->has_spice_levels ? '1' : '0' }}">
                <div class="card h-100 shadow-sm {{ $menu->is_available ? '' : 'opacity-50' }}">
                    @if($menu->foto)
                        <img src="{{ asset('storage/' . $menu->foto) }}" class="card-img-top" alt="{{ $menu->nama_produk }}" style="height: 120px; object-fit: cover;">
                    @else
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 120px;">
                            <span class="text-muted fs-2">
                                @if($menu->kategori == 'makanan') 🍜
                                @elseif($menu->kategori == 'minuman') 🥤
                                @else 🍿
                                @endif
                            </span>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column p-2">
                        <h6 class="card-title mb-1">{{ $menu->nama_produk }}</h6>

                        <div class="mb-1">
                            <span class="fw-bold text-primary">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                        </div>

                        @if($menu->has_spice_levels)
                            <div class="mb-1">
                                            <small class="badge bg-danger">🌶️ Pilih Level Pedas</small>
                                        </div>
                                    @endif

                        <div class="mb-2">
                            @if($menu->stok > 0)
                                @if($menu->is_stok_terakhir)
                                    <small class="badge bg-danger stock-status-badge">❗ Tersisa satu</small>
                                @elseif($menu->is_stok_terbatas)
                                    <small class="badge bg-warning text-dark stock-status-badge">⚠️ Terbatas</small>
                                @else
                                    <small class="badge bg-success stock-status-badge">✓ Tersedia</small>
                                @endif
                            @else
                                <small class="badge bg-danger stock-status-badge">❌ Habis</small>
                            @endif
                        </div>

                        <div class="mt-auto">
                            @if($menu->is_available && $menu->stok > 0)
                                <button class="btn btn-primary w-100 add-to-cart"
                                        data-menu-id="{{ $menu->id }}"
                                        data-menu-name="{{ $menu->nama_produk }}"
                                        data-menu-price="{{ (int) $menu->harga }}"
                                        data-menu-stock="{{ $menu->stok }}"
                                        data-menu-spicy="{{ $menu->has_spice_levels ? '1' : '0' }}">
                                    ➕ Tambah
                                </button>
                            @else
                                <button class="btn btn-secondary w-100" disabled>❌ Habis</button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <h4 class="text-muted">Menu {{ ucfirst($kategori) }} belum tersedia</h4>
                    <p class="text-muted">Silakan pilih kategori lain</p>
                </div>
            </div>
        @endforelse
    </div>

    @if(method_exists($menus, 'links') && $menus->hasPages())
        <div class="row">
            <div class="col-12 d-flex justify-content-center mt-3">
                {{ $menus->links() }}
            </div>
        </div>
    @endif
</div>

<div id="floatingCart" class="floating-cart" style="display: none;">
    <div class="cart-content">
        <div class="cart-info">
            <div class="cart-icon">🛒</div>
            <div class="cart-details">
                <div class="cart-items"><span id="cartCount">0</span> Item</div>
                <div class="cart-price" id="cartTotal">Rp 0</div>
            </div>
        </div>
        <div class="cart-actions">
            <button id="clearCartBtn" class="btn-cart-action" title="Kosongkan Keranjang">🗑️</button>
            <button id="checkoutBtn" class="btn-checkout">Checkout →</button>
        </div>
    </div>
</div>

<div class="modal fade" id="spiceLevelModal" tabindex="-1" aria-labelledby="spiceLevelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="spiceLevelModalLabel">Pilih Tingkat Kepedasan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">Pilih level pedas untuk <span id="spiceMenuName" class="fw-semibold"></span>.</p>
                <div class="row g-2" id="spiceLevelOptions">
                    @for ($level = 1; $level <= 8; $level++)
                        <div class="col-3">
                            <button type="button" class="btn btn-outline-primary w-100 spice-level-option" data-level="{{ $level }}">{{ $level }}</button>
                        </div>
                    @endfor
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="confirmSpiceLevelBtn" disabled>Tambah ke Keranjang</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg modal-fullscreen-sm-down">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cartModalLabel">Ringkasan Pesanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body cart-modal-body">
                <div id="cartItemsContainer" class="list-group"></div>
                <div class="d-flex justify-content-between align-items-center mt-3 mb-3">
                    <span class="fw-semibold">Total Pesanan</span>
                    <span id="modalCartTotal" class="fs-5 fw-bold">Rp 0</span>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Metode Pembayaran</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="metode_pembayaran" id="paymentCash" value="cash" checked>
                        <label class="form-check-label" for="paymentCash">Cash</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="metode_pembayaran" id="paymentQRIS" value="qris">
                        <label class="form-check-label" for="paymentQRIS">QRIS</label>
                    </div>
                </div>
            </div>
            <div class="modal-footer cart-modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" id="checkoutSubmitBtn" class="btn btn-primary">Bayar Sekarang</button>
            </div>
        </div>
    </div>
</div>

<div id="loadingOverlay" class="d-none" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255,255,255,0.8); z-index: 9999; display: flex; align-items: center; justify-content: center;">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let refreshInterval;
    let selectedSpiceLevel = null;
    let pendingSpicyMenu = null;

    const cartModal = new bootstrap.Modal(document.getElementById('cartModal'));
    const spiceLevelModal = new bootstrap.Modal(document.getElementById('spiceLevelModal'));

    function formatCurrency(value) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
    }

    function createCartKey(menuId, spiceLevel) {
        return spiceLevel ? `${menuId}-lvl-${spiceLevel}` : `${menuId}`;
    }

    function getMenuPayload(target) {
        return {
            menu_id: target.dataset.menuId,
            nama_produk: target.dataset.menuName,
            harga: parseInt(target.dataset.menuPrice, 10) || 0,
            stok: parseInt(target.dataset.menuStock || '0', 10),
            has_spice_levels: target.dataset.menuSpicy === '1',
        };
    }

    function getMenuStock(menuId) {
        const menuCard = document.querySelector(`.menu-item[data-menu-id="${menuId}"]`);
        if (!menuCard) {
            const fallbackButton = document.querySelector(`button.add-to-cart[data-menu-id="${menuId}"]`);
            return fallbackButton ? parseInt(fallbackButton.dataset.menuStock || '0', 10) : 0;
        }

        const stockFromCard = parseInt(menuCard.dataset.menuStock || '0', 10);
        if (!Number.isNaN(stockFromCard)) {
            return stockFromCard;
        }

        const addButton = menuCard.querySelector('button.add-to-cart');
        if (addButton) {
            const stockFromButton = parseInt(addButton.dataset.menuStock || '0', 10);
            if (!Number.isNaN(stockFromButton)) {
                return stockFromButton;
            }
        }

        return 0;
    }

    function loadCart() {
        const cart = JSON.parse(localStorage.getItem('cart') || '{}');
        let needsSave = false;

        for (const cartKey in cart) {
            if (!Object.prototype.hasOwnProperty.call(cart, cartKey)) {
                continue;
            }
            const item = cart[cartKey];
            if (!item || !item.menu_id) {
                continue;
            }

            const menuCard = document.querySelector(`.menu-item[data-menu-id="${item.menu_id}"]`);
            const isSpicyMenu = item.has_spice_levels || (menuCard ? menuCard.dataset.menuSpicy === '1' : false);

            if (isSpicyMenu && item.spice_level === undefined) {
                item.spice_level = null;
                needsSave = true;
            }
        }

        if (needsSave) {
            localStorage.setItem('cart', JSON.stringify(cart));
        }

        updateCartDisplay();
        return cart;
    }

    function saveCart(cart) {
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartDisplay();
        renderCartModal();
    }

    function validateCartItem(item) {
        const menuCard = document.querySelector(`.menu-item[data-menu-id="${item.menu_id}"]`);
        const isSpicyMenu = item.has_spice_levels || (menuCard ? menuCard.dataset.menuSpicy === '1' : false);

        if (isSpicyMenu && (item.spice_level === undefined || item.spice_level === null || item.spice_level === '')) {
            return `Menu ${item.nama_produk} memerlukan level kepedasan. Silakan hapus dan tambahkan kembali dengan memilih level pedas.`;
        }

        if (isSpicyMenu && (!Number.isInteger(item.spice_level) && !/^[1-8]$/.test(String(item.spice_level)))) {
            return `Level kepedasan untuk menu ${item.nama_produk} tidak valid.`;
        }

        const stock = getMenuStock(item.menu_id);
        if ((item.jumlah || 0) > stock) {
            return `Stok tidak mencukupi untuk ${item.nama_produk}. Tersisa ${stock}.`;
        }

        return null;
    }

    function validateCart(cart) {
        for (const cartKey in cart) {
            if (!Object.prototype.hasOwnProperty.call(cart, cartKey)) {
                continue;
            }
            const item = cart[cartKey];
            if (!item || !item.menu_id) {
                continue;
            }
            const errorMessage = validateCartItem(item);
            if (errorMessage) {
                return errorMessage;
            }
        }
        return null;
    }

    function addMenuToCart(menuPayload, spiceLevel = null) {
        const cart = JSON.parse(localStorage.getItem('cart') || '{}');
        const cartKey = createCartKey(menuPayload.menu_id, spiceLevel);

        const currentQuantity = cart[cartKey]?.jumlah || 0;
        const stock = getMenuStock(menuPayload.menu_id);

        if (currentQuantity + 1 > stock) {
            alert(`Stok tidak mencukupi untuk ${menuPayload.nama_produk}. Tersisa ${stock}.`);
            return;
        }

        if (!cart[cartKey]) {
            cart[cartKey] = {
                menu_id: menuPayload.menu_id,
                jumlah: 0,
                nama_produk: menuPayload.nama_produk,
                harga: menuPayload.harga,
                spice_level: spiceLevel,
                has_spice_levels: menuPayload.has_spice_levels,
            };
        }

        cart[cartKey].jumlah += 1;
        cart[cartKey].spice_level = spiceLevel;
        cart[cartKey].has_spice_levels = menuPayload.has_spice_levels;
        saveCart(cart);
    }

    function updateCartDisplay() {
        const cart = JSON.parse(localStorage.getItem('cart') || '{}');
        let totalItems = 0;
        let totalPrice = 0;

        Object.values(cart).forEach(item => {
            if (item && item.jumlah > 0) {
                totalItems += item.jumlah;
                totalPrice += (item.harga || 0) * item.jumlah;
            }
        });

        document.getElementById('cartCount').textContent = totalItems;
        document.getElementById('cartTotal').textContent = formatCurrency(totalPrice);
        document.getElementById('floatingCart').style.display = totalItems > 0 ? 'flex' : 'none';
    }

    function buildCartItemRow(cartKey, item) {
        const spiceLabel = item.spice_level ? `<div class="text-muted mb-1">Level Pedas: ${item.spice_level}</div>` : (item.spice_level === null ? `<div class="text-danger mb-1">Level pedas belum dipilih</div>` : '');

        return `
            <div class="list-group-item cart-item-row d-flex flex-column flex-md-row justify-content-between align-items-start gap-3">
                <div class="flex-grow-1">
                    <div class="fw-semibold mb-1">${item.nama_produk || 'Menu #' + item.menu_id}</div>
                    ${spiceLabel}
                    <div class="text-muted mb-1">${formatCurrency(item.harga || 0)} x ${item.jumlah}</div>
                    <div class="text-muted">Subtotal: ${formatCurrency((item.harga || 0) * item.jumlah)}</div>
                </div>
                <div class="cart-item-actions d-flex gap-2 align-items-center mt-3 mt-md-0">
                    <button class="btn btn-outline-secondary btn-sm decrease-item cart-qty-btn" data-cart-key="${cartKey}" type="button">-</button>
                    <span class="btn btn-light btn-sm px-3 cart-qty-pill">${item.jumlah}</span>
                    <button class="btn btn-outline-secondary btn-sm increase-item cart-qty-btn" data-cart-key="${cartKey}" type="button">+</button>
                    <button class="btn btn-outline-danger btn-sm remove-item cart-remove-btn" data-cart-key="${cartKey}" type="button">Hapus</button>
                </div>
            </div>
        `;
    }

    function renderCartModal() {
        const cart = JSON.parse(localStorage.getItem('cart') || '{}');
        const container = document.getElementById('cartItemsContainer');
        container.innerHTML = '';

        const cartKeys = Object.keys(cart);
        if (cartKeys.length === 0) {
            container.innerHTML = '<div class="text-center text-muted py-4">Keranjang kosong. Tambahkan menu terlebih dahulu.</div>';
            document.getElementById('modalCartTotal').textContent = formatCurrency(0);
            return;
        }

        let totalPrice = 0;
        cartKeys.forEach(cartKey => {
            const item = cart[cartKey];
            if (!item || item.jumlah <= 0) {
                return;
            }
            totalPrice += (item.harga || 0) * item.jumlah;
            container.insertAdjacentHTML('beforeend', buildCartItemRow(cartKey, item));
        });

        document.getElementById('modalCartTotal').textContent = formatCurrency(totalPrice);
    }

    function adjustCartItemQuantity(cartKey, delta) {
        const cart = JSON.parse(localStorage.getItem('cart') || '{}');
        if (!cart[cartKey]) {
            return;
        }

        if (delta > 0) {
            const item = cart[cartKey];
            const stock = getMenuStock(item.menu_id);
            if (item.jumlah + 1 > stock) {
                alert(`Stok tidak mencukupi untuk ${item.nama_produk}. Tersisa ${stock}.`);
                return;
            }
        }

        cart[cartKey].jumlah = Math.max(0, cart[cartKey].jumlah + delta);
        if (cart[cartKey].jumlah === 0) {
            delete cart[cartKey];
        }
        saveCart(cart);
    }

    function removeCartItem(cartKey) {
        const cart = JSON.parse(localStorage.getItem('cart') || '{}');
        if (!cart[cartKey]) {
            return;
        }
        delete cart[cartKey];
        saveCart(cart);
    }

    function openSpiceModal(menuPayload) {
        pendingSpicyMenu = menuPayload;
        selectedSpiceLevel = null;
        document.getElementById('spiceMenuName').textContent = menuPayload.nama_produk;
        document.getElementById('confirmSpiceLevelBtn').disabled = true;
        document.querySelectorAll('.spice-level-option').forEach(button => {
            button.classList.remove('active', 'btn-primary');
            button.classList.add('btn-outline-primary');
        });
        spiceLevelModal.show();
    }

    function refreshMenuData() {
        const kategori = new URLSearchParams(window.location.search).get('kategori') || 'makanan';

        fetch(`/api/menu-data?kategori=${kategori}`)
            .then(response => response.json())
            .then(data => updateMenuDisplay(data.menus))
            .catch(error => console.error('Error refreshing menu:', error));
    }

    function updateMenuDisplay(menus) {
        menus.forEach(menuData => {
            const menuCard = document.querySelector(`[data-menu-id="${menuData.id}"]`);
            if (!menuCard) {
                return;
            }

            menuCard.dataset.menuSpicy = menuData.has_spice_levels ? '1' : '0';
            const addButton = menuCard.querySelector('.add-to-cart, .btn-secondary');
            const card = menuCard.querySelector('.card');
            const stockBadge = menuCard.querySelector('.stock-status-badge');

            if (menuData.is_available && menuData.stok > 0) {
                card.classList.remove('opacity-50');
                if (addButton) {
                    addButton.className = 'btn btn-primary w-100 add-to-cart';
                    addButton.disabled = false;
                    addButton.dataset.menuSpicy = menuData.has_spice_levels ? '1' : '0';
                    addButton.dataset.menuStock = menuData.stok;
                    addButton.textContent = '➕ Tambah';
                }
                if (menuCard) {
                    menuCard.dataset.menuStock = menuData.stok;
                }
            } else if (addButton) {
                card.classList.add('opacity-50');
                addButton.className = 'btn btn-secondary w-100';
                addButton.disabled = true;
                addButton.textContent = '❌ Habis';
            }

            if (stockBadge) {
                    if (menuData.stok > 0) {
                        if (menuData.is_stok_terakhir) {
                        stockBadge.className = 'badge bg-danger stock-status-badge';
                        stockBadge.textContent = '❗ Tersisa satu';
                        } else if (menuData.is_stok_terbatas) {
                        stockBadge.className = 'badge bg-warning text-dark stock-status-badge';
                        stockBadge.textContent = `⚠️ Terbatas (${menuData.stok})`;
                        } else {
                        stockBadge.className = 'badge bg-success stock-status-badge';
                        stockBadge.textContent = `✓ Tersedia (${menuData.stok})`;
                        }
                    } else {
                    stockBadge.className = 'badge bg-danger stock-status-badge';
                    stockBadge.textContent = '❌ Habis';
                }
            }
        });
    }

    let isAddingToCart = false;

    document.addEventListener('click', function(e) {
        const target = e.target.closest('.add-to-cart');
        if (!target || isAddingToCart) {
            return;
        }

        e.preventDefault();
        e.stopPropagation();

        const menuPayload = getMenuPayload(target);
        if (menuPayload.has_spice_levels) {
            openSpiceModal(menuPayload);
            return;
        }

        isAddingToCart = true;
        addMenuToCart(menuPayload);
        const oldText = target.textContent;
        target.textContent = '✓ Ditambahkan!';
        target.style.background = '#28a745';
        setTimeout(() => {
            target.textContent = oldText;
            target.style.background = '';
            isAddingToCart = false;
        }, 1000);
    });

    document.querySelectorAll('.spice-level-option').forEach(button => {
        button.addEventListener('click', function() {
            selectedSpiceLevel = parseInt(this.dataset.level, 10);
            document.querySelectorAll('.spice-level-option').forEach(option => {
                option.classList.remove('active', 'btn-primary');
                option.classList.add('btn-outline-primary');
            });
            this.classList.remove('btn-outline-primary');
            this.classList.add('active', 'btn-primary');
            document.getElementById('confirmSpiceLevelBtn').disabled = false;
        });
    });

    document.getElementById('confirmSpiceLevelBtn').addEventListener('click', function() {
        if (!pendingSpicyMenu || !selectedSpiceLevel) {
            return;
        }

        addMenuToCart(pendingSpicyMenu, selectedSpiceLevel);
        pendingSpicyMenu = null;
        selectedSpiceLevel = null;
        spiceLevelModal.hide();
    });

    document.getElementById('checkoutBtn').addEventListener('click', function() {
        const cart = loadCart();
        if (Object.keys(cart).length === 0) {
            alert('Keranjang Anda masih kosong!');
            return;
        }

        const validationError = validateCart(cart);
        if (validationError) {
            alert(validationError);
            return;
        }

        renderCartModal();
        cartModal.show();
    });

    document.getElementById('cartItemsContainer').addEventListener('click', function(e) {
        const button = e.target.closest('button');
        if (!button) return;

        const cartKey = button.dataset.cartKey;
        if (!cartKey) return;

        if (button.classList.contains('decrease-item')) {
            adjustCartItemQuantity(cartKey, -1);
        }

        if (button.classList.contains('increase-item')) {
            adjustCartItemQuantity(cartKey, 1);
        }

        if (button.classList.contains('remove-item')) {
            removeCartItem(cartKey);
        }
    });

    function setLoading(active) {
        const overlay = document.getElementById('loadingOverlay');
        overlay.classList.toggle('d-none', !active);
    }

    document.getElementById('checkoutSubmitBtn').addEventListener('click', function() {
        const cart = JSON.parse(localStorage.getItem('cart') || '{}');
        if (Object.keys(cart).length === 0) {
            alert('Keranjang Anda masih kosong!');
            cartModal.hide();
            return;
        }

        const validationError = validateCart(cart);
        if (validationError) {
            alert(validationError);
            return;
        }

        const selectedPayment = document.querySelector('input[name="metode_pembayaran"]:checked');
        if (!selectedPayment) {
            alert('Silakan pilih metode pembayaran.');
            return;
        }

        setLoading(true);

        fetch('{{ route("checkout.store") }}', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({
                metode_pembayaran: selectedPayment.value,
                cart: cart,
            }),
        })
        .then(async response => {
            const contentType = response.headers.get('content-type') || '';
            if (!contentType.includes('application/json')) {
                const text = await response.text();
                throw { message: 'Unexpected response from server', details: text };
            }
            const data = await response.json();
            if (!response.ok) {
                throw data;
            }
            return data;
        })
        .then(data => {
            localStorage.removeItem('cart');
            saveCart({});
            cartModal.hide();
            alert(data.message || 'Pesanan berhasil dibuat!');
        })
        .catch(error => {
            console.error('Checkout error:', error);
            alert(error.message || error?.error || 'Terjadi kesalahan saat memproses pembayaran.');
        })
        .finally(() => {
            setLoading(false);
        });
    });

    document.getElementById('clearCartBtn').addEventListener('click', function() {
        if (confirm('Yakin ingin mengosongkan keranjang?')) {
            localStorage.removeItem('cart');
            updateCartDisplay();
            renderCartModal();
        }
    });

    refreshInterval = setInterval(refreshMenuData, 30000);
    loadCart();

    window.addEventListener('beforeunload', function() {
        if (refreshInterval) {
            clearInterval(refreshInterval);
        }
    });
});
</script>

<style>
.menu-item {
    max-width: 540px;
}

.menu-item .card {
    transition: all 0.3s ease;
    min-height: 280px;
    border: 1px solid rgba(255, 31, 122, 0.08);
    border-radius: 22px;
    overflow: hidden;
    background: rgba(255, 255, 255, 0.96);
    box-shadow: 0 14px 30px rgba(255, 31, 122, 0.08);
}

.menu-item .card:hover {
    transform: translateY(-6px) rotate(-0.4deg);
    box-shadow: 0 18px 40px rgba(255, 31, 122, 0.16);
}

.opacity-50 {
    opacity: 0.5;
}

.floating-cart {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(135deg, #ff1f7a 0%, #ff6fa0 100%);
    box-shadow: 0 -8px 24px rgba(255, 31, 122, 0.18);
    padding: 12px 20px;
    z-index: 1000;
    animation: slideUp 0.3s ease-in-out;
}

@keyframes slideUp {
    from {
        transform: translateY(100%);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.cart-content {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
}

.cart-info {
    display: flex;
    align-items: center;
    gap: 15px;
    flex: 1;
}

.cart-icon {
    font-size: 28px;
    animation: bounce 1s infinite;
}

@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-5px); }
}

.cart-details {
    color: white;
}

.cart-items {
    font-weight: bold;
    font-size: 14px;
}

.cart-price {
    font-size: 18px;
    font-weight: bold;
    margin-top: 2px;
}

.cart-actions {
    display: flex;
    gap: 10px;
    align-items: center;
}

.btn-cart-action {
    background: rgba(255, 255, 255, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: white;
    padding: 8px 12px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 16px;
    transition: all 0.3s ease;
}

.btn-cart-action:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: scale(1.05);
}

.btn-checkout {
    background: #ffffff;
    color: #ff1f7a;
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
    font-size: 14px;
    transition: all 0.3s ease;
    white-space: nowrap;
}

.btn-checkout:hover {
    background: #fff0f5;
    transform: scale(1.05);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

@media (max-width: 768px) {
    .cart-content {
        flex-wrap: wrap;
        gap: 10px;
    }

    .cart-actions {
        width: 100%;
        justify-content: flex-end;
    }

    .floating-cart {
        padding: 10px 15px;
    }

    .btn-checkout {
        padding: 8px 16px;
        font-size: 13px;
    }
}

body {
    padding-bottom: 80px;
}

.cart-modal-body {
    max-height: min(60vh, 520px);
    padding-bottom: 1rem;
}

.cart-modal-footer {
    position: sticky;
    bottom: 0;
    z-index: 2;
    background: rgba(255, 255, 255, 0.96);
    border-top: 1px solid rgba(255, 31, 122, 0.12);
    box-shadow: 0 -6px 18px rgba(255, 31, 122, 0.08);
}

.cart-item-row {
    padding: 0.9rem 1rem;
}

.cart-item-actions {
    flex-wrap: wrap;
}

.cart-qty-btn {
    min-width: 40px;
    min-height: 40px;
}

.cart-qty-pill {
    min-width: 44px;
    min-height: 40px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.cart-remove-btn {
    min-height: 40px;
}

@media (max-width: 576px) {
    .cart-modal-body {
        max-height: calc(100vh - 220px);
        padding: 0.9rem 0.9rem 1rem;
    }

    .cart-modal-footer {
        gap: 0.75rem;
        padding: 0.9rem;
    }

    .cart-modal-footer .btn {
        flex: 1 1 0;
        min-height: 46px;
    }

    .cart-item-row {
        padding: 0.85rem;
    }

    .cart-item-actions {
        width: 100%;
        justify-content: space-between;
    }

    .cart-remove-btn {
        flex: 1 1 auto;
    }
}
</style>
@endsection
