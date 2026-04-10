# Panduan Konfigurasi Sistem Login

## 1. Mengubah Kode Admin

**File:** `app/Http/Controllers/CustomerLoginController.php`

**Method:** `verifyAdminCode()`

```php
public function verifyAdminCode(Request $request)
{
    $request->validate([
        'code' => 'required|string',
    ]);

    // UBAH KODE DI SINI: ganti '00' dengan kode yang Anda inginkan
    if ($request->code === '00') {  // ← UBAH KE KODE BARU
        session(['admin_access' => true]);
        return redirect('/login');
    }

    return back()->withErrors(['code' => 'Kode rahasia tidak valid.']);
}
```

**Contoh:**
- Kode lama: `'00'`
- Kode baru: `'1234'`

Ubah menjadi:
```php
if ($request->code === '1234') {
```

## 2. Menambah Meja Baru

### Cara 1: Menggunakan Seeder

**File:** `database/seeders/TableSeeder.php`

Ubah nilai `$totalMeja`:
```php
$totalMeja = 20; // Ubah dari 10 menjadi 20
```

Jalankan:
```bash
php artisan db:seed --class=TableSeeder
```

### Cara 2: Menggunakan Database Query

Login ke database, lalu jalankan:
```sql
INSERT INTO tables (table_number, status, created_at, updated_at) 
VALUES 
('11', 'available', NOW(), NOW()),
('12', 'available', NOW(), NOW()),
('13', 'available', NOW(), NOW());
```

### Cara 3: Menggunakan Tinker

```bash
php artisan tinker
```

Kemudian ketik:
```
App\Models\Table::create(['table_number' => '11', 'status' => 'available']);
App\Models\Table::create(['table_number' => '12', 'status' => 'available']);
```

## 3. Mengubah Format Nomor Meja

**File:** `database/seeders/TableSeeder.php`

Ganti bagian ini:
```php
for ($i = 1; $i <= $totalMeja; $i++) {
    Table::create([
        'table_number' => (string) $i,
        'status' => 'available',
    ]);
}
```

Dengan format custom:
```php
$tables = ['A1', 'A2', 'A3', 'B1', 'B2', 'B3', 'C1', 'C2'];
foreach ($tables as $tableNumber) {
    Table::create([
        'table_number' => $tableNumber,
        'status' => 'available',
    ]);
}
```

## 4. Reset Database dan Seed dari Awal

```bash
php artisan migrate:fresh --seed
```

Perintah ini akan:
- Drop semua tabel
- Jalankan semua migrations
- Seed data baru (termasuk 10 meja dan 1 admin test user)

## 5. Menampilkan Daftar Meja

Untuk melihat semua meja yang tersedia:

```bash
php artisan tinker
```

Ketik:
```
App\Models\Table::all();
```

Atau untuk melihat meja dengan customer yang sedang aktif:
```
App\Models\Table::with('customers')->get();
```

## 6. Customisasi Pesan Error

**File:** `app/Http/Controllers/CustomerLoginController.php`

Method `customerLogin()`:
```php
if (!$table) {
    // Ubah pesan error di sini
    return back()->withErrors(['table_number' => 'Nomor meja tidak ditemukan.']);
}
```

Ganti dengan pesan yang Anda inginkan, misalnya:
```php
return back()->withErrors(['table_number' => 'Meja nomor tersebut tidak tersedia']);
```

## 7. Redirect Setelah Login Pelanggan

**File:** `app/Http/Controllers/CustomerLoginController.php`

Method `customerLogin()`, baris terakhir:
```php
return redirect('/menu');  // ← Ubah ke page lain jika diinginkan
```

Misalnya redirect ke home:
```php
return redirect('/home');
```

## 8. Mengubah Warna Desain

Semua styling menggunakan Bootstrap inline styles dengan warna:

| Warna | Hex | Lokasi |
|-------|-----|--------|
| Pink Utama | `#ff1f7a` | Buttons, navbar background |
| Pink Terang | `#ffd0e7` | Header background |
| Blue | `#00b5e2` | Links, text highlights |

**File:** `resources/views/customer/login.blade.php`

Cari dan ganti warna, misalnya:
- `#ff1f7a` → `#yourcolor`
- `#ffd0e7` → `#yourcolor`

## 9. Menambah Validasi Custom

**File:** `app/Http/Controllers/CustomerLoginController.php`

Contoh: membatasi panjang nama customer

```php
public function customerLogin(Request $request)
{
    $request->validate([
        'table_number' => 'required|string',
        'name' => 'required|string|max:255|min:3', // Tambahkan min:3
    ]);
    // ... rest of code
}
```

## 10. Logout Admin

Admin logout dilakukan via tombol Logout di navbar, dan akan redirect ke halaman login.

Customer logout dilakukan via tombol Logout di navbar, dan akan:
- Update `logged_out_at` di database
- Hapus session
- Redirect ke halaman login pelanggan

---

**Tips Keamanan:**
- Ganti kode admin secara berkala
- Jangan tampilkan kode admin di tempat umum
- Backup database secara rutin
- Gunakan HTTPS di production
