# Sistem Informasi Manajemen Aset Desa

Aplikasi web untuk mengelola aset desa dengan fitur pencatatan barang masuk/keluar, disposisi, dan laporan berbasis diagram.

## Fitur Utama

### 1. Manajemen Aset
- Pencatatan aset dengan detail lengkap (nama, kategori, brand, model, serial number, dll)
- Kategori aset yang dapat dikustomisasi
- Status kondisi aset (baik, rusak, hilang)
- Kode aset otomatis berdasarkan kategori

### 2. Transaksi Aset
- Pencatatan barang masuk dan keluar
- Sistem approval untuk transaksi
- Tracking harga dan total nilai
- Integrasi dengan departemen

### 3. Sistem Disposisi
- Disposisi aset ke departemen tertentu
- Informasi penerima dan tujuan penggunaan
- Status approval disposisi
- Tracking penggunaan aset

### 4. Laporan dan Analisis
- Laporan transaksi dengan diagram
- Laporan aset per kategori dan kondisi
- Laporan disposisi per departemen
- Grafik pembelian bulanan
- Export data laporan

### 5. Sistem User dan Role
- **Super Admin**: Akses penuh termasuk restore data yang dihapus
- **Admin**: Akses ke seluruh aplikasi kecuali restore dan setting umum
- **Staff**: Akses terbatas untuk input dan lihat data aset
- **Kepala Desa**: Akses untuk approval dan monitoring

## Teknologi yang Digunakan

- **Backend**: Laravel 12.x
- **Database**: MySQL
- **Frontend**: Bootstrap 5, Chart.js
- **Authentication**: Laravel Auth
- **Icons**: Font Awesome

## Instalasi

1. Clone repository
```bash
git clone [repository-url]
cd aset_desa_app
```

2. Install dependencies
```bash
composer install
```

3. Setup environment
```bash
cp .env.example .env
php artisan key:generate
```

4. Konfigurasi database di file `.env`
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=aset_desa
DB_USERNAME=root
DB_PASSWORD=
```

5. Jalankan migrasi dan seeder
```bash
php artisan migrate:fresh --seed
```

6. Jalankan server
```bash
php artisan serve
```

## Akun Default

Setelah menjalankan seeder, tersedia akun default:

| Role | Email | Password |
|------|-------|----------|
| Super Admin | superadmin@desa.com | password |
| Admin | admin@desa.com | password |
| Staff | staff@desa.com | password |
| Kepala Desa | kepaladesa@desa.com | password |

## Struktur Database

### Tabel Utama
- `users` - Data pengguna dengan role dan departemen
- `roles` - Role pengguna dengan permissions
- `departments` - Data departemen desa
- `asset_categories` - Kategori aset
- `assets` - Data aset desa
- `transactions` - Transaksi barang masuk/keluar
- `dispositions` - Disposisi aset ke departemen

### Relasi
- User → Role (belongsTo)
- User → Department (belongsTo)
- Asset → AssetCategory (belongsTo)
- Transaction → Asset (belongsTo)
- Transaction → User (belongsTo)
- Transaction → Department (belongsTo)
- Disposition → Transaction (belongsTo)
- Disposition → Department (belongsTo)

## Fitur Keamanan

- Role-based access control (RBAC)
- Middleware untuk proteksi route
- Soft delete untuk data penting
- Validasi input yang ketat
- CSRF protection

## API Endpoints

### Authentication
- `GET /login` - Form login
- `POST /login` - Proses login
- `POST /logout` - Logout

### Assets
- `GET /assets` - Daftar aset
- `GET /assets/create` - Form tambah aset
- `POST /assets` - Simpan aset
- `GET /assets/{id}` - Detail aset
- `GET /assets/{id}/edit` - Form edit aset
- `PUT /assets/{id}` - Update aset
- `DELETE /assets/{id}` - Hapus aset
- `GET /assets/{id}/restore` - Restore aset (Super Admin)

### Transactions
- `GET /transactions` - Daftar transaksi
- `GET /transactions/create` - Form tambah transaksi
- `POST /transactions` - Simpan transaksi
- `GET /transactions/{id}` - Detail transaksi
- `GET /transactions/{id}/edit` - Form edit transaksi
- `PUT /transactions/{id}` - Update transaksi
- `DELETE /transactions/{id}` - Hapus transaksi
- `POST /transactions/{id}/approve` - Approve transaksi
- `POST /transactions/{id}/reject` - Reject transaksi

### Dispositions
- `GET /dispositions` - Daftar disposisi
- `GET /dispositions/create` - Form tambah disposisi
- `POST /dispositions` - Simpan disposisi
- `GET /dispositions/{id}` - Detail disposisi
- `GET /dispositions/{id}/edit` - Form edit disposisi
- `PUT /dispositions/{id}` - Update disposisi
- `DELETE /dispositions/{id}` - Hapus disposisi
- `POST /dispositions/{id}/approve` - Approve disposisi
- `POST /dispositions/{id}/reject` - Reject disposisi

### Reports
- `GET /reports` - Dashboard laporan
- `GET /reports/transactions` - Laporan transaksi
- `GET /reports/assets` - Laporan aset
- `GET /reports/dispositions` - Laporan disposisi

## Kontribusi

1. Fork repository
2. Buat feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## Lisensi

Distributed under the MIT License. See `LICENSE` for more information.

## Kontak

- Email: [email@example.com]
- Project Link: [https://github.com/username/aset_desa_app]

## Screenshots

### Dashboard
![Dashboard](screenshots/dashboard.png)

### Manajemen Aset
![Assets](screenshots/assets.png)

### Laporan
![Reports](screenshots/reports.png)