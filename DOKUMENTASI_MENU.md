# 📋 DOKUMENTASI SISTEM MENU CRUD

## 🎯 Fitur yang Diimplementasikan

### ✅ **1. CRUD Menu Lengkap**
- **Admin**: Create, Read, Update, Delete menu
- **Petugas**: Quick toggle on/off, update stok real-time
- **Customer**: View menu dengan kategori

### ✅ **2. Sistem Kategori**
- 🍜 **Makanan**: Mie, nasi, dll
- 🥤 **Minuman**: Teh, jus, dll
- 🍿 **Snack**: Kerupuk, tahu, dll

### ✅ **3. Manajemen Stok**
- Input angka cepat untuk update stok
- Toggle on/off untuk disable menu
- Alert "Stok Terbatas!" jika ≤ 10
- Real-time sync ke customer view

### ✅ **4. Upload Foto Produk**
- Support JPG, PNG, GIF
- Max 2MB
- Storage di `storage/app/public/menus/`

### ✅ **5. UI/UX Design**
- Grid layout dengan cards
- Navbar kategori sticky
- Sidebar admin dengan toggle
- Responsive design
- Color scheme Gacoan

---

## 🗂️ Database Structure

### Tabel `menus`
```sql
CREATE TABLE menus (
    id BIGINT PRIMARY KEY,
    nama_produk VARCHAR(255),
    kategori ENUM('makanan', 'minuman', 'snack'),
    harga DECIMAL(10,2),
    stok INT DEFAULT 0,
    is_available BOOLEAN DEFAULT TRUE,
    foto VARCHAR(255) NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Sample Data (via MenuSeeder)
- **Makanan**: 4 items (Mie Gacoan Original, Pedas, Seafood, Ayam)
- **Minuman**: 4 items (Es Teh, Jeruk, Jus Alpukat, Air Mineral)
- **Snack**: 3 items (Kerupuk, Tahu Crispy, Bakwan)

---

## 🛣️ Routes

### Customer Routes
```php
GET  /menu              → CustomerMenuController@index
GET  /api/menu-data     → CustomerMenuController@getMenuData
```

### Admin Routes (middleware: auth)
```php
GET    /admin/menus              → AdminMenuController@index
GET    /admin/menus/create       → AdminMenuController@create
POST   /admin/menus              → AdminMenuController@store
GET    /admin/menus/{id}/edit    → AdminMenuController@edit
PUT    /admin/menus/{id}         → AdminMenuController@update
DELETE /admin/menus/{id}         → AdminMenuController@destroy

POST   /admin/menus/{id}/toggle-availability  → toggle on/off
POST   /admin/menus/{id}/update-stock         → update stock
```

---

## 🎨 Views Structure

```
resources/views/
├── menu.blade.php                    # Customer menu view
├── admin/
│   └── menus/
│       ├── index.blade.php          # Admin menu list with sidebar
│       ├── create.blade.php         # Add new menu form
│       └── edit.blade.php           # Edit menu form
```

---

## ⚙️ Controllers

### AdminMenuController
- **index()**: List menu by kategori dengan pagination
- **create()**: Form tambah menu
- **store()**: Simpan menu baru + upload foto
- **edit()**: Form edit menu
- **update()**: Update menu + foto
- **destroy()**: Hapus menu + foto
- **toggleAvailability()**: AJAX toggle on/off
- **updateStock()**: AJAX update stok

### CustomerMenuController
- **index()**: Tampilkan menu customer dengan kategori
- **getMenuData()**: API untuk real-time updates

---

## 🔄 Real-time Sync

### Mekanisme
1. Petugas update stok via AJAX
2. Customer view auto-refresh setiap 30 detik
3. Menu yang habis langsung disabled di customer view

### AJAX Endpoints
```javascript
// Toggle availability
POST /admin/menus/{id}/toggle-availability

// Update stock
POST /admin/menus/{id}/update-stock

// Get menu data for refresh
GET /api/menu-data?kategori={kategori}
```

---

## 📱 UI Features

### Admin Panel
- **Sidebar Kategori**: Toggle-able di mobile
- **Grid Cards**: Edit, delete, toggle, stock input
- **Real-time Updates**: AJAX tanpa refresh
- **Pagination**: 12 items per page

### Customer View
- **Sticky Navbar**: Kategori selalu visible saat scroll
- **Grid Cards**: Foto, harga, stok status
- **Auto-refresh**: Update setiap 30 detik
- **Disabled State**: Menu habis otomatis disabled

---

## 🎯 User Roles

### 👨‍💼 Admin
- Akses penuh CRUD
- Upload foto produk
- Set harga dan kategori
- View semua menu

### 👷 Petugas
- Toggle on/off menu
- Update stok real-time
- View stock status
- Tidak bisa edit nama/harga

### 👥 Customer
- View menu by kategori
- Lihat status stok
- Add to cart (placeholder)
- Real-time availability

---

## 🚀 Testing Guide

### 1. Login sebagai Customer
```
URL: http://localhost:8000
Nomor Meja: 1
Nama: Budi
→ Redirect ke /menu
```

### 2. Login sebagai Admin
```
URL: http://localhost:8000
Klik "Admin?"
Kode: 00
→ Redirect ke /login
Email: test@example.com
Password: password
→ Redirect ke /home
```

### 3. Akses Admin Menu
```
URL: /admin/menus
→ Kelola menu dengan sidebar kategori
```

### 4. Test Real-time Sync
1. Buka tab customer menu
2. Buka tab admin menu
3. Update stok di admin
4. Customer view auto-update dalam 30 detik

---

## 🛠️ Customization

### Mengubah Kategori
Edit di:
- `database/migrations/create_menus_table.php`
- `resources/views/admin/menus/create.blade.php`
- `resources/views/admin/menus/edit.blade.php`
- `resources/views/menu.blade.php`

### Mengubah Stok Alert Threshold
Edit di `app/Models/Menu.php`:
```php
public function getIsStokTerbatasAttribute()
{
    return $this->stok <= 10 && $this->stok > 0; // Ubah 10 ke angka lain
}
```

### Mengubah Refresh Interval
Edit di `resources/views/menu.blade.php`:
```javascript
refreshInterval = setInterval(refreshMenuData, 30000); // 30 detik
```

---

## 📊 Sample Data

### Menu yang Sudah Ada:
- **Mie Gacoan Original** (Makanan) - Rp 15,000 - Stok: 50
- **Es Teh Manis** (Minuman) - Rp 5,000 - Stok: 100
- **Kerupuk Udang** (Snack) - Rp 8,000 - Stok: 60
- **Air Mineral** (Minuman) - Stok: 0 (Habis)
- **Mie Gacoan Ayam** (Makanan) - Stok: 8 (Terbatas)

---

## 🎨 Color Scheme

| Element | Color | Hex |
|---------|-------|-----|
| Primary | Pink | #ff1f7a |
| Light Pink | Background | #ffd0e7 |
| Blue | Links | #00b5e2 |
| Success | Green | Bootstrap default |
| Warning | Yellow | Bootstrap default |
| Danger | Red | Bootstrap default |

---

## 📝 Next Steps (Optional)

1. **Shopping Cart**: Implement add to cart functionality
2. **Order Management**: Create order system
3. **Payment Integration**: Integrate payment gateway
4. **Order History**: Track customer orders
5. **Staff Management**: Multiple staff accounts
6. **Reports**: Sales and inventory reports

---

**Status: ✅ COMPLETED & READY TO USE**

Server running at: `http://localhost:8000`