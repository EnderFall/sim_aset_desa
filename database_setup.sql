-- Database setup untuk SIM Aset Desa
-- Jalankan script ini di MySQL untuk membuat database

CREATE DATABASE IF NOT EXISTS aset_desa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE aset_desa;

-- Pastikan database sudah dibuat sebelum menjalankan migrasi Laravel
-- Setelah database dibuat, jalankan:
-- php artisan migrate:fresh --seed
