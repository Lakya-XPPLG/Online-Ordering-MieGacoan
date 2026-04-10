# 🛒 Dokumentasi Sistem Order & Cart

## 📋 Ringkasan Fitur yang Ditambahkan

Sistem checkout dan order management yang lengkap untuk Mie Gacoan dengan fitur:
1. **Floating Cart Bar** - Bar sticky di bagian bawah menampilkan keranjang real-time
2. **Checkout Page** - Halaman untuk konfirmasi pesanan dan memilih metode pembayaran
3. **Admin Order History** - Dashboard untuk admin melihat dan mengelola pesanan pelanggan

---

## 🗄️ Database Schema

### Table: `orders`
```sql
- id (Primary Key)
- customer_id (FK -> customers.id)
- table_id (FK -> tables.id)
- total_harga (decimal)
- metode_pembayaran (enum: 'bayar_di_kasir', 'qris')
- status_pembayaran (enum: 'belum_bayar', 'sudah_bayar')
- admin_id (FK -> users.id, nullable)
- timestamps
```

### Table: `order_items`
```sql
- id (Primary Key)
- order_id (FK -> orders.id)
- menu_id (FK -> menus.id)
- jumlah (integer)
- harga_satuan (decimal)
- subtotal (decimal)
- timestamps
```

---

## 🎨 Frontend Implementation

### 1. Floating Cart Bar (menu.blade.php)

**Lokasi**: Sticky bar di bagian bawah halaman menu pelanggan

**Fitur**:
- Menampilkan jumlah item dalam keranjang
- Menampilkan total harga secara real-time
- Tombol checkout untuk melanjutkan ke halaman checkout
- Tombol clear cart untuk mengosongkan keranjang
- Auto-hide jika keranjang kosong

**Styling**:
- Warna gradient pink (#ff1f7a ke #ff6fa0)
- Responsive design untuk mobile
- Animasi bounce pada icon keranjang

### 2. Checkout Page (checkout.blade.php)

**Lokasi**: `/checkout`

**Fitur**:
- Ringkasan pesanan dengan detail item
- Informasi pelanggan (read-only)
- Pilihan metode pembayaran
  - Bayar di Kasir
  - QRIS
- Tombol untuk melanjutkan checkout
- Link kembali ke menu

### 3. Admin Order History (admin/orders/index.blade.php)

**Lokasi**: `/admin/orders`

**Fitur Utama**:
- Tabel daftar semua pesanan dengan:
  - ID Pesanan
  - Nomor Meja
  - Nama Pelanggan
  - Detail Pesanan
  - Total Harga
  - Metode Pembayaran (Bayar di Kasir/QRIS)
  - Status Pembayaran (Belum/Sudah Bayar)
  - Nama Kasir (optional)
  - Tanggal & Jam Pesanan

**Filter**:
- Filter by Status Pembayaran (Belum Bayar / Sudah Bayar)
- Filter by Metode Pembayaran (Bayar di Kasir / QRIS)
- Filter by Date Range (Dari tanggal - Ke tanggal)

**Aksi**:
- 👁️ View detail pesanan
- ✏️ Update status pembayaran
- 🗑️ Hapus pesanan

### 4. Admin Order Detail (admin/orders/show.blade.php)

**Lokasi**: `/admin/orders/{id}`

**Informasi**:
- Ringkasan pesanan dengan semua detail
- Informasi pelanggan
- Daftar item yang dipesan
- Informasi kasir (who processed)
- Total harga

**Aksi**:
- Konfirmasi pembayaran (jika belum bayar)
- Batalkan pembayaran (jika sudah bayar)
- Hapus pesanan (dan restore stok)

---

## 🔧 Backend Implementation

### 1. Models

#### Order Model (`app/Models/Order.php`)
```php
- relationships: customer(), table(), admin(), items()
- scopes: pending(), paid()
- fillable: customer_id, table_id, total_harga, metode_pembayaran, status_pembayaran, admin_id
```

#### OrderItem Model (`app/Models/OrderItem.php`)
```php
- relationships: order(), menu()
- fillable: order_id, menu_id, jumlah, harga_satuan, subtotal
```

### 2. Controllers

#### CheckoutController
- `showCheckoutForm()` - Display checkout form dengan cart data dari session
- `storeOrder()` - Create order dan order items, decrement menu stock

#### AdminOrderController
- `index()` - Display list of orders dengan filters
- `show()` - Display order detail
- `updatePaymentStatus()` - Update payment status dan assign kasir
- `destroy()` - Delete order dan restore stock

#### CustomerMenuController (updated)
- `saveCart()` - Save cart from localStorage ke session

### 3. Routes

```php
// Customer routes
GET /checkout - Tampilkan form checkout
POST /checkout - Submit order
POST /api/cart/save - Save cart to session

// Admin routes
GET /admin/orders - Order history list
GET /admin/orders/{id} - Order detail
PUT /admin/orders/{id}/payment-status - Update status
DELETE /admin/orders/{id} - Delete order
```

---

## 💾 Cart Flow

### 1. Add to Cart (Client-side)
```javascript
// Data disimpan di localStorage
cart = {
    "1": { "jumlah": 2 },
    "3": { "jumlah": 1 }
}
```

### 2. Checkout
```
1. User click "Checkout" button
2. JavaScript send cart via AJAX ke /api/cart/save
3. Server save cart di session (cart_data)
4. Redirect ke /checkout page
5. Display checkout form dengan data dari session
6. User submit form dengan metode pembayaran
7. CheckoutController create Order & OrderItems
8. Stock dihitung berkurang
```

### 3. Order Processing
- Pesanan tersimpan di database
- Admin dapat melihat di `/admin/orders`
- Admin dapat update status pembayaran
- Jika order dihapus, stok otomatis dikembalikan

---

## 🔐 Security Features

1. **CSRF Protection** - Semua form POST menggunakan @csrf token
2. **Middleware Authentication** - Checkout routes dan admin routes terlindungi
3. **Data Validation** - Input di-validate sebelum disimpan
4. **Authorization** - Admin routes hanya accessible untuk authenticated users
5. **Stock Management** - Stock berkurang saat order dibuat, restored jika dihapus

---

## 📱 Responsive Design

- **Desktop**: Full-width layout dengan cart bar di bawah
- **Tablet**: Adjusted grid untuk menu cards
- **Mobile**: 
  - Stacked layout untuk order list
  - Cart bar menggunakan full-width
  - Touch-friendly buttons

---

## 🎯 User Flow

### Pelanggan
```
1. Login sebagai pelanggan (table number + nama)
2. Browse menu (kategori: Makanan, Minuman, Snack)
3. Click "Tambah ke Keranjang" untuk setiap menu
4. Lihat floating cart bar di bawah
5. Click "Checkout" saat siap
6. Fill checkout form
7. Pilih metode pembayaran
8. Submit pesanan
9. Pesanan tercatat di database
10. Lihat notifikasi sukses dengan Order ID
```

### Admin
```
1. Login sebagai admin
2. Kelola menu di "Kelola Menu"
3. Lihat pesanan di "Daftar Pesanan"
4. View detail pesanan
5. Update status pembayaran ketika pelanggan sudah bayar
6. Hapus pesanan jika diperlukan
```

---

## 🧪 Testing Checklist

- [ ] Add to cart functionality works
- [ ] Floating cart displays correct count
- [ ] Floating cart displays correct total price
- [ ] Checkout page loads dengan correct items
- [ ] Order berhasil dibuat dengan correct data
- [ ] Stock berkurang sesuai jumlah pesanan
- [ ] Admin dapat melihat semua orders
- [ ] Admin filters work correctly
- [ ] Update payment status works
- [ ] Delete order restores stock
- [ ] Responsive design pada mobile

---

## 🚀 Deployment Notes

### Requirements
- Laravel 10+
- MySQL 8.0+
- PHP 8.1+
- Bootstrap 5
- localStorage support di browser

### Installation
```bash
# Run migrations
php artisan migrate

# Seed dummy data (optional)
php artisan db:seed

# Cache clearing (jika ada perubahan)
php artisan route:clear
php artisan config:clear
```

### Environment Variables
Pastikan `.env` sudah dikonfigurasi dengan benar:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_gacoan
DB_USERNAME=root
DB_PASSWORD=
```

---

## 📞 Support

Untuk pertanyaan atau issues:
1. Check console browser untuk error messages
2. Check Laravel logs di `storage/logs/laravel.log`
3. Verify database connection dan migrations
4. Clear cache dan restart server

---

**Last Updated**: April 7, 2026  
**Version**: 1.0.0
