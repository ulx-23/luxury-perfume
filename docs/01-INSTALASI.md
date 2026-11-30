# 1. Dokumentasi Instalasi

Dokumen ini menjelaskan langkah-langkah instalasi aplikasi **Luxury Perfume E-Commerce** pada lingkungan lokal (Laragon) maupun server produksi.

---

## 1.1 Prasyarat Sistem

- **PHP:** 8.1 atau 8.2+ dengan ekstensi aktif: `intl`, `mbstring`, `curl`, `gd`, `mysqli`, `json`, `openssl`, `zip`, `dom`, `xml`
- **Database:** MySQL 8.0+ atau MariaDB 10.4+
- **Web Server:** Apache 2.4 (`mod_rewrite` aktif) atau Nginx
- **Dependency Manager:** Composer 2.x

---

## 1.2 Langkah Instalasi pada Laragon

1. **Tempatkan kode sumber proyek** di direktori:
   ```text
   D:\laragon\www\luxury-perfume
   ```
2. **Instal dependensi Composer** (jika memasang ulang pada mesin baru):
   ```powershell
   cd D:\laragon\www\luxury-perfume
   composer install
   ```
3. **Siapkan konfigurasi `.env`:**
   - Salin file `env` menjadi `.env` bila belum ada, lalu buat kunci enkripsi:
     ```powershell
     php spark key:generate
     ```
   - Sesuaikan kredensial database pada `.env`:
     ```ini
     database.default.hostname = 127.0.0.1
     database.default.database = luxury_perfume
     database.default.username = root
     database.default.password =
     database.default.DBDriver = MySQLi
     ```
4. **Buat database MySQL:**
   ```sql
   CREATE DATABASE IF NOT EXISTS luxury_perfume CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
5. **Jalankan Migrasi & Seeder Database:**
   ```powershell
   php spark migrate
   php spark db:seed DatabaseSeeder
   ```
   *(Alternatif: Anda juga dapat mengimpor file dump SQL siap pakai di `database/luxury_perfume.sql` melalui HeidiSQL / phpMyAdmin).*
6. **Pastikan izin tulis pada folder penyimpanan:**
   - `writable/` (cache, logs, session, uploads)
   - `public/uploads/` (foto produk, banner, logo, avatar, foto ulasan)
7. **Akses Aplikasi:**
   - Buka browser ke `http://localhost/luxury-perfume/` atau reload Laragon untuk membuka `http://luxury-perfume.test/`.

---

## 1.3 Deployment ke Server Production

1. Ubah `CI_ENVIRONMENT = production` dan isi `app.baseURL = 'https://domain-anda.com/'` serta `app.forceGlobalSecureRequests = true` di `.env`.
2. Arahkan `DocumentRoot` web server langsung ke folder `/public` agar file sistem (`app/`, `.env`, `writable/`, `vendor/`) tidak berada di direktori publik.
3. Aktifkan sertifikat SSL/HTTPS dan daftarkan URL Webhook `https://domain-anda.com/webhook/midtrans` di dashboard Midtrans Production.
