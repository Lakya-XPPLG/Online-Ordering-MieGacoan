@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row d-none d-md-flex">
        <div id="sidebar" class="col-md-3 col-lg-2 border-end" style="min-height: 100vh; position: sticky; top: 0; background: linear-gradient(180deg, rgba(255, 242, 248, 0.95), rgba(255, 255, 255, 0.96));">
            <div class="p-3">
                <h5 class="mb-3">Kategori Menu</h5>
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.menus.index', ['kategori' => 'makanan']) }}" class="btn btn-outline-primary {{ $kategori == 'makanan' ? 'active' : '' }}">🍜 Makanan</a>
                    <a href="{{ route('admin.menus.index', ['kategori' => 'minuman']) }}" class="btn btn-outline-success {{ $kategori == 'minuman' ? 'active' : '' }}">🥤 Minuman</a>
                    <a href="{{ route('admin.menus.index', ['kategori' => 'snack']) }}" class="btn btn-outline-warning {{ $kategori == 'snack' ? 'active' : '' }}">🍿 Snack</a>
                </div>

                <hr>

                <div class="d-grid">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createMenuModal">➕ Tambah Menu</button>
                </div>
            </div>
        </div>

        <div class="col-md-9 col-lg-10">
            <div class="p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="mb-0 gacoan-page-title">Menu {{ ucfirst($kategori) }}</h2>
                    <div>
                        <span class="badge bg-info">{{ $menus->total() }} item</span>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="row">
                    @forelse($menus as $menu)
                        <div class="col-6 col-lg-4 mb-4">
                            <div class="card h-100 gacoan-card shadow-sm">
                                @if($menu->foto)
                                    <img src="{{ asset('storage/' . $menu->foto) }}" class="card-img-top" alt="{{ $menu->nama_produk }}" style="height: 200px; object-fit: cover;">
                                @else
                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                        <span class="text-muted">📷 No Image</span>
                                    </div>
                                @endif

                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">{{ $menu->nama_produk }}</h5>
                                    <p class="card-text text-primary fw-bold">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>

                                    @if($menu->kategori === 'makanan' && $menu->has_spice_levels)
                                        <div class="mb-2">
                                            <small class="badge bg-danger">🌶️ Pilih Level Pedas</small>
                                        </div>
                                    @endif

                                    <div class="mb-3">
                                        <label class="form-label small">Stok:</label>
                                        <div class="input-group input-group-sm">
                                            <input type="number" class="form-control stock-input" data-menu-id="{{ $menu->id }}" value="{{ $menu->stok }}" min="0">
                                            <button class="btn btn-outline-secondary btn-sm update-stock" data-menu-id="{{ $menu->id }}">💾</button>
                                        </div>
                                        <div class="stock-warning mt-1">
                                            @if($menu->is_stok_terakhir)
                                                <small class="text-danger fw-semibold">❗ Tersisa satu</small>
                                            @elseif($menu->is_stok_terbatas)
                                                <small class="text-warning">⚠️ Stok Terbatas!</small>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="mt-auto">
                                        <div class="d-flex gap-2 mb-2">
                                            <button class="btn btn-sm {{ $menu->is_available ? 'btn-success' : 'btn-secondary' }} toggle-availability" data-menu-id="{{ $menu->id }}">{{ $menu->is_available ? '✅ Aktif' : '❌ Nonaktif' }}</button>
                                        </div>

                                        <div class="d-flex gap-2">
                                            <button type="button" class="btn btn-outline-primary btn-sm edit-menu-btn" data-menu-id="{{ $menu->id }}" data-nama="{{ $menu->nama_produk }}" data-kategori="{{ $menu->kategori }}" data-harga="{{ $menu->harga }}" data-stok="{{ $menu->stok }}" data-has-spice-levels="{{ $menu->has_spice_levels ? '1' : '0' }}" data-foto="{{ $menu->foto ? asset('storage/' . $menu->foto) : '' }}" data-bs-toggle="modal" data-bs-target="#editMenuModal">✏️ Edit</button>
                                            <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}" class="d-inline" onsubmit="return confirm('Yakin hapus menu ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm">🗑️ Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="text-center py-5">
                                <h4 class="text-muted">Belum ada menu {{ $kategori }}</h4>
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createMenuModal">➕ Tambah Menu Pertama</button>
                            </div>
                        </div>
                    @endforelse
                </div>

                @if($menus->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $menus->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="d-md-none">
        <div class="p-3 bg-light border-bottom">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="mb-0 h4">Menu {{ ucfirst($kategori) }}</h2>
                <span class="badge bg-info">{{ $menus->total() }} item</span>
            </div>

            <div class="mb-3">
                <h6 class="mb-2">Kategori Menu</h6>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('admin.menus.index', ['kategori' => 'makanan']) }}" class="btn btn-sm {{ $kategori == 'makanan' ? 'btn-primary' : 'btn-outline-primary' }}">🍜 Makanan</a>
                    <a href="{{ route('admin.menus.index', ['kategori' => 'minuman']) }}" class="btn btn-sm {{ $kategori == 'minuman' ? 'btn-success' : 'btn-outline-success' }}">🥤 Minuman</a>
                    <a href="{{ route('admin.menus.index', ['kategori' => 'snack']) }}" class="btn btn-sm {{ $kategori == 'snack' ? 'btn-warning' : 'btn-outline-warning' }}">🍿 Snack</a>
                </div>
            </div>

            <div class="text-center">
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createMenuModal">➕ Tambah Menu</button>
            </div>
        </div>

        <div class="p-3">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row">
                @forelse($menus as $menu)
                    <div class="col-6 mb-3">
                        <div class="card h-100 gacoan-card shadow-sm">
                            @if($menu->foto)
                                <img src="{{ asset('storage/' . $menu->foto) }}" class="card-img-top" alt="{{ $menu->nama_produk }}" style="height: 150px; object-fit: cover;">
                            @else
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 150px;">
                                    <span class="text-muted">📷 No Image</span>
                                </div>
                            @endif

                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title">{{ $menu->nama_produk }}</h6>
                                <p class="card-text text-primary fw-bold small">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>

                                @if($menu->kategori === 'makanan' && $menu->has_spice_levels)
                                    <div class="mb-2">
                                        <small class="badge bg-danger">🌶️ Pilih Level Pedas</small>
                                    </div>
                                @endif

                                <div class="mb-2">
                                    <label class="form-label small">Stok:</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control stock-input" data-menu-id="{{ $menu->id }}" value="{{ $menu->stok }}" min="0">
                                        <button class="btn btn-outline-secondary btn-sm update-stock" data-menu-id="{{ $menu->id }}">💾</button>
                                    </div>
                                    <div class="stock-warning mt-1">
                                        @if($menu->is_stok_terakhir)
                                            <small class="text-danger fw-semibold">❗ Tersisa satu</small>
                                        @elseif($menu->is_stok_terbatas)
                                            <small class="text-warning">⚠️ Stok Terbatas!</small>
                                        @endif
                                    </div>
                                </div>

                                <div class="mt-auto">
                                    <div class="d-flex gap-1 mb-2">
                                        <button class="btn btn-sm {{ $menu->is_available ? 'btn-success' : 'btn-secondary' }} toggle-availability" data-menu-id="{{ $menu->id }}">{{ $menu->is_available ? '✅ Aktif' : '❌ Nonaktif' }}</button>
                                    </div>

                                    <div class="d-flex gap-1">
                                        <button type="button" class="btn btn-outline-primary btn-sm edit-menu-btn" data-menu-id="{{ $menu->id }}" data-nama="{{ $menu->nama_produk }}" data-kategori="{{ $menu->kategori }}" data-harga="{{ $menu->harga }}" data-stok="{{ $menu->stok }}" data-has-spice-levels="{{ $menu->has_spice_levels ? '1' : '0' }}" data-foto="{{ $menu->foto ? asset('storage/' . $menu->foto) : '' }}" data-bs-toggle="modal" data-bs-target="#editMenuModal">✏️ Edit</button>
                                        <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}" class="d-inline" onsubmit="return confirm('Yakin hapus menu ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">🗑️ Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <h4 class="text-muted">Belum ada menu {{ $kategori }}</h4>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createMenuModal">➕ Tambah Menu Pertama</button>
                        </div>
                    </div>
                @endforelse
            </div>

            @if($menus->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $menus->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    function syncSpiceOptionVisibility(categoryFieldId, wrapperId, checkboxId) {
        const categoryField = document.getElementById(categoryFieldId);
        const wrapper = document.getElementById(wrapperId);
        const checkbox = document.getElementById(checkboxId);

        if (!categoryField || !wrapper || !checkbox) {
            return;
        }

        const show = categoryField.value === 'makanan';
        wrapper.style.display = show ? 'block' : 'none';

        if (!show) {
            checkbox.checked = false;
        }
    }

    function renderStockWarning(container, data) {
        if (!container) {
            return;
        }

        if (data.is_stok_terakhir) {
            container.innerHTML = '<small class="text-danger fw-semibold">❗ Tersisa satu</small>';
            return;
        }

        if (data.is_stok_terbatas && data.stok > 0) {
            container.innerHTML = '<small class="text-warning">⚠️ Stok Terbatas!</small>';
            return;
        }

        container.innerHTML = '';
    }

    document.querySelectorAll('.toggle-availability').forEach(btn => {
        btn.addEventListener('click', function() {
            const menuId = this.dataset.menuId;
            const button = this;

            fetch(`/admin/menus/${menuId}/toggle-availability`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    button.className = data.is_available ? 'btn btn-sm btn-success toggle-availability' : 'btn btn-sm btn-secondary toggle-availability';
                    button.textContent = data.is_available ? '✅ Aktif' : '❌ Nonaktif';
                }
            })
            .catch(error => console.error('Error:', error));
        });
    });

    document.querySelectorAll('.update-stock').forEach(btn => {
        btn.addEventListener('click', function() {
            const menuId = this.dataset.menuId;
            const input = document.querySelector(`.stock-input[data-menu-id="${menuId}"]`);

            fetch(`/admin/menus/${menuId}/update-stock`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ stok: input.value })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    input.value = data.stok;
                    renderStockWarning(input.closest('.card-body')?.querySelector('.stock-warning'), data);
                }
            })
            .catch(error => console.error('Error:', error));
        });
    });

    document.getElementById('create_kategori')?.addEventListener('change', function() {
        syncSpiceOptionVisibility('create_kategori', 'createSpiceLevelWrapper', 'create_has_spice_levels');
    });

    document.getElementById('edit_kategori')?.addEventListener('change', function() {
        syncSpiceOptionVisibility('edit_kategori', 'editSpiceLevelWrapper', 'edit_has_spice_levels');
    });

    syncSpiceOptionVisibility('create_kategori', 'createSpiceLevelWrapper', 'create_has_spice_levels');
    syncSpiceOptionVisibility('edit_kategori', 'editSpiceLevelWrapper', 'edit_has_spice_levels');

    document.getElementById('createMenuForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(async response => {
            const contentType = response.headers.get('content-type') || '';
            if (!contentType.includes('application/json')) {
                const text = await response.text();
                throw new Error('Server returned non-JSON response: ' + text.substring(0, 200));
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('createMenuModal')).hide();
                location.reload();
            } else {
                let errorMessage = data.message || 'Unknown error';
                if (data.errors) {
                    errorMessage += '\n\n' + Object.values(data.errors).flat().join('\n');
                }
                alert(errorMessage);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menyimpan menu: ' + error.message);
        });
    });

    document.querySelectorAll('.edit-menu-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('edit_nama_produk').value = this.dataset.nama;
            document.getElementById('edit_kategori').value = this.dataset.kategori;
            document.getElementById('edit_harga').value = this.dataset.harga;
            document.getElementById('edit_stok').value = this.dataset.stok;
            document.getElementById('edit_has_spice_levels').checked = this.dataset.hasSpiceLevels === '1';

            syncSpiceOptionVisibility('edit_kategori', 'editSpiceLevelWrapper', 'edit_has_spice_levels');

            document.getElementById('editMenuForm').action = `/admin/menus/${this.dataset.menuId}`;
            document.getElementById('currentPreviewNama').textContent = this.dataset.nama;
            document.getElementById('currentPreviewKategori').textContent = this.dataset.kategori;
            document.getElementById('currentPreviewHarga').textContent = `Rp ${Number(this.dataset.harga).toLocaleString('id-ID')}`;
            document.getElementById('currentPreviewStok').textContent = this.dataset.stok;
            document.getElementById('currentPreviewSpice').textContent = this.dataset.hasSpiceLevels === '1' ? 'Ya, pilih level 1-8' : 'Tidak';
            document.getElementById('currentMenuPreview').style.display = 'block';

            const imageContainer = document.getElementById('currentImageContainer');
            const image = document.getElementById('currentImage');
            if (this.dataset.foto) {
                image.src = this.dataset.foto;
                imageContainer.style.display = 'block';
            } else {
                imageContainer.style.display = 'none';
            }
        });
    });

    document.getElementById('editMenuForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(async response => {
            const contentType = response.headers.get('content-type') || '';
            if (!contentType.includes('application/json')) {
                const text = await response.text();
                throw new Error('Server returned non-JSON response: ' + text.substring(0, 200));
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('editMenuModal')).hide();
                location.reload();
            } else {
                let errorMessage = data.message || 'Unknown error';
                if (data.errors) {
                    errorMessage += '\n\n' + Object.values(data.errors).flat().join('\n');
                }
                alert(errorMessage);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat mengupdate menu: ' + error.message);
        });
    });
});
</script>

<div class="modal fade" id="createMenuModal" tabindex="-1" aria-labelledby="createMenuModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createMenuModalLabel">➕ Tambah Menu Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form method="POST" action="{{ route('admin.menus.store') }}" enctype="multipart/form-data" id="createMenuForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_produk" class="form-label">Nama Produk *</label>
                        <input type="text" class="form-control @error('nama_produk') is-invalid @enderror" id="nama_produk" name="nama_produk" value="{{ old('nama_produk') }}" required>
                        @error('nama_produk')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="create_kategori" class="form-label">Kategori *</label>
                        <select class="form-select @error('kategori') is-invalid @enderror" id="create_kategori" name="kategori" required>
                            <option value="">Pilih Kategori</option>
                            <option value="makanan" {{ old('kategori') == 'makanan' ? 'selected' : '' }}>🍜 Makanan</option>
                            <option value="minuman" {{ old('kategori') == 'minuman' ? 'selected' : '' }}>🥤 Minuman</option>
                            <option value="snack" {{ old('kategori') == 'snack' ? 'selected' : '' }}>🍿 Snack</option>
                        </select>
                        @error('kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3" id="createSpiceLevelWrapper" style="display: none;">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" id="create_has_spice_levels" name="has_spice_levels">
                            <label class="form-check-label" for="create_has_spice_levels">Menu ini memiliki pilihan tingkat kepedasan 1 - 8</label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga (Rp) *</label>
                        <input type="number" class="form-control @error('harga') is-invalid @enderror" id="harga" name="harga" value="{{ old('harga') }}" min="0" required>
                        @error('harga')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="stok" class="form-label">Stok *</label>
                        <input type="number" class="form-control @error('stok') is-invalid @enderror" id="stok" name="stok" value="{{ old('stok', 0) }}" min="0" required>
                        @error('stok')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto Produk</label>
                        <input type="file" class="form-control @error('foto') is-invalid @enderror" id="foto" name="foto" accept="image/*">
                        <div class="form-text">Format: JPG, PNG, GIF. Max: 2MB</div>
                        @error('foto')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">💾 Simpan Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editMenuModal" tabindex="-1" aria-labelledby="editMenuModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editMenuModalLabel">✏️ Edit Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form method="POST" action="" enctype="multipart/form-data" id="editMenuForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_nama_produk" class="form-label">Nama Produk *</label>
                        <input type="text" class="form-control" id="edit_nama_produk" name="nama_produk" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_kategori" class="form-label">Kategori *</label>
                        <select class="form-select" id="edit_kategori" name="kategori" required>
                            <option value="">Pilih Kategori</option>
                            <option value="makanan">🍜 Makanan</option>
                            <option value="minuman">🥤 Minuman</option>
                            <option value="snack">🍿 Snack</option>
                        </select>
                    </div>

                    <div class="mb-3" id="editSpiceLevelWrapper" style="display: none;">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" id="edit_has_spice_levels" name="has_spice_levels">
                            <label class="form-check-label" for="edit_has_spice_levels">Menu ini memiliki pilihan tingkat kepedasan 1 - 8</label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="edit_harga" class="form-label">Harga (Rp) *</label>
                        <input type="number" class="form-control" id="edit_harga" name="harga" min="0" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_stok" class="form-label">Stok *</label>
                        <input type="number" class="form-control" id="edit_stok" name="stok" min="0" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_foto" class="form-label">Foto Produk</label>
                        <input type="file" class="form-control" id="edit_foto" name="foto" accept="image/*">
                        <div class="form-text">Format: JPG, PNG, GIF. Max: 2MB. Biarkan kosong jika tidak ingin mengubah foto.</div>
                    </div>

                    <div id="currentMenuPreview" class="mb-4 p-3 border rounded bg-light" style="display: none;">
                        <h6 class="mb-3">Preview Menu Sebelumnya</h6>
                        <div class="row">
                            <div class="col-md-4 mb-3 mb-md-0" id="currentImageContainer" style="display: none;">
                                <label class="form-label">Foto Saat Ini:</label>
                                <div>
                                    <img id="currentImage" src="" alt="Current Image" class="img-thumbnail" style="max-width: 200px;">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <p class="mb-1"><strong>Nama Produk:</strong> <span id="currentPreviewNama"></span></p>
                                <p class="mb-1"><strong>Kategori:</strong> <span id="currentPreviewKategori"></span></p>
                                <p class="mb-1"><strong>Harga:</strong> <span id="currentPreviewHarga"></span></p>
                                <p class="mb-1"><strong>Stok:</strong> <span id="currentPreviewStok"></span></p>
                                <p class="mb-0"><strong>Level Pedas:</strong> <span id="currentPreviewSpice"></span></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">💾 Update Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
