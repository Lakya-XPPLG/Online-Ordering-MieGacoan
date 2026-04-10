# Dokumentasi Sistem Login Restoran Gacoan

## Ringkasan Perubahan

Sistem login telah diubah dari login admin-only menjadi sistem dual-login:
1. **Login Pelanggan** - Halaman utama (/) untuk pelanggan login dengan nomor meja
2. **Login Admin** - Tersembunyi di halaman `/admin-access` dengan kode rahasia

## Database Tables

### Tabel: `tables`
Menyimpan informasi nomor meja restoran.

| Kolom | Tipe | Deskripsi |
|-------|------|-----------|
| id | bigint | Primary key |
| table_number | string | Nomor meja (unik) |
| status | string | Status meja (available/occupied) |
| timestamps | timestamp | Created/Updated at |

### Tabel: `customers`
Menyimpan session pelanggan yang login.

| Kolom | Tipe | Deskripsi |
|-------|------|-----------|
| id | bigint | Primary key |
| name | string | Nama pelanggan |
| table_id | bigint | FK ke tabel tables |
| logged_in_at | timestamp | Waktu login |
| logged_out_at | timestamp | Waktu logout (nullable) |
| timestamps | timestamp | Created/Updated at |

## Alur Login

### 1. Login Pelanggan (Halaman Utama `/`)
- Pelanggan membuka website
- Masukkan **Nomor Meja** (1-10)
- Masukkan **Nama Anda**
- Klik **Masuk**
- Jika berhasil → redirect ke `/menu`
- Jika nomor meja tidak ditemukan → tampil error

Contoh Data Login:
- Nomor Meja: `1`
- Nama: `Budi`

### 2. Admin Access (`/admin-access`)
- Admin klik link "Admin?" di halaman login pelanggan
- Masukkan kode rahasia: `00`
- Jika benar → redirect ke `/login` (halaman admin login)
- Sekarang admin bisa login atau register

### 3. Admin Login/Register
- Akses halaman login: `/login`
- Akses halaman register: `/register`
- Hanya bisa diakses setelah memasukkan kode `00` di halaman admin access

## Routes

| Method | Route | Controller | Deskripsi |
|--------|-------|-----------|-----------|
| GET | `/` | CustomerLoginController@showCustomerLogin | Form login pelanggan |
| POST | `/customer-login` | CustomerLoginController@customerLogin | Proses login pelanggan |
| GET | `/admin-access` | CustomerLoginController@showAdminAccess | Form admin access |
| POST | `/admin-verify` | CustomerLoginController@verifyAdminCode | Verifikasi kode admin |
| POST | `/customer-logout` | CustomerLoginController@logout | Logout pelanggan |
| GET | `/login` | LoginController@showLoginForm | Form admin login |
| POST | `/login` | LoginController@login | Proses admin login |
| GET | `/register` | RegisterController@showRegistrationForm | Form admin register |
| POST | `/register` | RegisterController@register | Proses admin register |
| GET | `/home` | HomeController@index | Dashboard |
| GET | `/menu` | HomeController@index | Menu (sama dengan /home) |

## Models

### Table Model (`app/Models/Table.php`)
```php
class Table extends Model {
    public function customers() {
        return $this->hasMany(Customer::class);
    }
}
```

### Customer Model (`app/Models/Customer.php`)
```php
class Customer extends Model {
    public function table() {
        return $this->belongsTo(Table::class);
    }
}
```

## Navigasi (nav.blade.php)

Navigasi berubah berdasarkan status login:

### Status: Belum Login
- Tidak menampilkan menu (hanya Logo)

### Status: Customer Login
- Tombol Menu
- Tombol Pesanan
- Dropdown dengan nama pelanggan + nomor meja
- Logout button

### Status: Admin Login
- Tombol Menu
- Tombol Daftar Pesanan
- Dropdown dengan nama admin
- Logout button

## Seeder

Untuk menambah data meja, gunakan seeder:

```bash
php artisan db:seed --class=TableSeeder
```

Data yang ditambahkan:
- 10 meja dengan nomor 1-10
- Status: available

### Menambah Meja Secara Manual (Database)

```sql
INSERT INTO tables (table_number, status, created_at, updated_at) 
VALUES ('11', 'available', NOW(), NOW());
```

## Warna yang Digunakan

All colors from existing design are maintained:
- Pink/Magenta: `#ff1f7a`
- Light Pink: `#ffd0e7`
- Blue/Cyan: `#00b5e2`
- Purple: `#6b6b94`

## Struktur Folder

```
resources/
├── views/
│   ├── customer/
│   │   └── login.blade.php (Form login pelanggan)
│   ├── admin-access.blade.php (Form kode admin)
│   ├── layouts/
│   │   └── nav.blade.php (Updated navigation)
│   └── ...
app/
├── Http/
│   └── Controllers/
│       ├── CustomerLoginController.php (Baru)
│       └── HomeController.php (Updated)
├── Models/
│   ├── Table.php (Baru)
│   └── Customer.php (Baru)
database/
├── migrations/
│   ├── create_tables_table.php (Baru)
│   └── create_customers_table.php (Baru)
└── seeders/
    └── TableSeeder.php (Baru)
```

## Testing

### Login Pelanggan
1. Buka `http://localhost:8000`
2. Nomor Meja: `1`
3. Nama: `Your Name`
4. Klik Masuk

### Login Admin
1. Buka `http://localhost:8000`
2. Klik "Admin?"
3. Masukkan Kode: `00`
4. Klik Verifikasi
5. Sekarang akses `/login` untuk admin login

## Notes

- Kode admin secara default adalah `00`, bisa diubah di `CustomerLoginController.php` method `verifyAdminCode()`
- Table numbers disimpan sebagai string, jadi bisa menggunakan format seperti "A1", "B2", dll
- Customer session disimpan di session Laravel, bukan database authentication
- Remember Me hanya berlaku untuk admin login, bukan customer

