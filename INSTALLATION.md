# Panduan Instalasi SIM Aset Desa

## Persyaratan Sistem

- PHP 8.1 atau lebih tinggi
- Composer
- MySQL 5.7 atau lebih tinggi
- Web server (Apache/Nginx) atau PHP built-in server

## Langkah-langkah Instalasi

### 1. Persiapan Database

Buat database MySQL dengan nama `aset_desa`:

```sql
CREATE DATABASE aset_desa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Konfigurasi Environment

Edit file `.env` dan sesuaikan konfigurasi database:

```env
APP_NAME="SIM Aset Desa"
APP_ENV=local
APP_KEY=base64:JNlxZwbJKm9D9OcIY8jangYIscuUtc1wQmt7HulZaxA=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=aset_desa
DB_USERNAME=root
DB_PASSWORD=your_password_here
```

### 3. Install Dependencies

```bash
composer install
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Jalankan Migrasi dan Seeder

```bash
php artisan migrate:fresh --seed
```

### 6. Jalankan Aplikasi

**Windows:**
```bash
run_app.bat
```

**Linux/Mac:**
```bash
./run_app.sh
```

**Manual:**
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

### 7. Akses Aplikasi

Buka browser dan akses: `http://localhost:8000`

## Akun Default

Setelah instalasi selesai, gunakan akun berikut untuk login:

| Role | Email | Password |
|------|-------|----------|
| Super Admin | superadmin@desa.com | password |
| Admin | admin@desa.com | password |
| Staff | staff@desa.com | password |
| Kepala Desa | kepaladesa@desa.com | password |

## Troubleshooting

### Error: Database Connection Failed
- Pastikan MySQL service berjalan
- Periksa konfigurasi database di file `.env`
- Pastikan database `aset_desa` sudah dibuat

### Error: Class not found
- Jalankan `composer install`
- Jalankan `composer dump-autoload`

### Error: Permission denied
- Pastikan folder `storage` dan `bootstrap/cache` memiliki permission write
- Jalankan `chmod -R 775 storage bootstrap/cache`

### Error: Key not set
- Jalankan `php artisan key:generate`

## Fitur Aplikasi

### 1. Manajemen Aset
- Tambah, edit, hapus aset
- Kategori aset
- Status kondisi aset
- Kode aset otomatis

### 2. Transaksi
- Barang masuk dan keluar
- Sistem approval
- Tracking harga

### 3. Disposisi
- Disposisi aset ke departemen
- Informasi penerima
- Tujuan penggunaan

### 4. Laporan
- Laporan transaksi dengan diagram
- Laporan aset per kategori
- Laporan disposisi
- Export data

### 5. User Management
- 4 level user dengan permission berbeda
- Role-based access control

## Support

Jika mengalami masalah, silakan:
1. Periksa log error di `storage/logs/laravel.log`
2. Pastikan semua persyaratan sistem terpenuhi
3. Hubungi administrator sistem
