# 2. Dokumentasi Konfigurasi Sistem

Seluruh konfigurasi operasional aplikasi dirancang berlapis: kredensial dasar pada `.env` dan pengaturan dinamis terenkripsi melalui **Dashboard Admin**.

---

## 2.1 Konfigurasi Environment (`.env`)

- `app.baseURL`: Kosongkan (`''`) pada Laragon agar sistem mendeteksi otomatis apakah diakses melalui `localhost/luxury-perfume/public/`, `luxury-perfume.test`, atau `php spark serve`. Pada server produksi, isi dengan domain HTTPS resmi.
- `app.defaultLocale = 'id'` dan `app.appTimezone = 'Asia/Jakarta'`.
- `encryption.key`: Digunakan oleh `SettingService` untuk mengenkripsi kredensial rahasia (`midtrans_server_key`, `midtrans_client_key`) menggunakan AES-256 sebelum disimpan di tabel `website_settings`.

---

## 2.2 Konfigurasi Midtrans Snap API

Masuk sebagai **Admin** atau **Super Admin**, lalu buka menu **Konfigurasi Website → Pembayaran (Midtrans/COD)** (`/admin/settings/payments`):

1. **Midtrans Aktif/Nonaktif:** Sakelar untuk mengaktifkan atau menyembunyikan opsi pembayaran Midtrans saat checkout.
2. **Environment Mode:** Pilih `Sandbox (Pengujian)` atau `Production (Live)`.
3. **Client Key & Server Key:**
   - Masukkan `Client Key` (`SB-Mid-client-...`) dan `Server Key` (`SB-Mid-server-...`) dari akun Midtrans MAP Anda.
   - Setelah disimpan, kunci rahasia **dienkripsi di database** dan **ditampilkan tersamar** (`SB-Mi••••••••••••xxxx`).
   - **Keamanan:** `Server Key` hanya pernah dibaca di sisi server (`MidtransService.php`) dan tidak pernah dikirim ke HTML/JavaScript browser.
4. **Mode Sandbox Lokal Tanpa Kunci Eksternal:**
   - Apabila pada mode `Sandbox` Anda belum memasukkan `Client Key`/`Server Key` Midtrans, sistem secara otomatis mengaktifkan **Panel Simulator Midtrans Sandbox** pada halaman pembayaran agar penguji tetap dapat mensimulasikan pembayaran VA/QRIS/GoPay serta menguji validasi signature SHA-512 & idempotency webhook secara penuh di localhost.
5. **Batas Waktu Pembayaran:** Default `24 jam`. Jika melewati batas waktu tersebut tanpa pelunasan, `InventoryService::releaseExpiredReservations()` secara otomatis membatalkan pesanan dan mengembalikan stok yang dicadangkan ke gudang.

---

## 2.3 Konfigurasi Cash on Delivery (COD)

Pada halaman `/admin/settings/payments`, administrator dapat mengatur:

- **Status COD Aktif/Nonaktif**
- **Biaya Tambahan Layanan COD** (contoh: `Rp 15.000`)
- **Batas Minimal & Maksimal Nilai Transaksi COD** (contoh: `Rp 150.000` – `Rp 5.000.000`)
- **Daftar Provinsi Wilayah COD:** Hanya alamat pengiriman pada provinsi yang dicentang yang dapat memilih metode pembayaran COD saat checkout.

---

## 2.4 Pengaturan Identitas, Visual Landing Page Builder & Tema Global

Pada menu **Website Management** (`/admin/website/builder`, `/admin/website/theme`, `/admin/website/header`, `/admin/website/footer`, `/admin/website/popups`, `/admin/website/media`, `/admin/website/seo`), administrator dapat mengelola seluruh tampilan homepage, warna 13 token, tipografi, logo, kolom footer, pengumuman bergilir, dan popup promosi secara visual dengan alur **Save Draft → Live Preview → Publish → Revision History**.

---

## 2.5 Konfigurasi SMTP Gmail & Kode OTP Autentikasi

Sistem menggunakan **SMTP Gmail** (`MailService.php`) untuk mengirimkan kode verifikasi **OTP 6 digit** berdesain HTML **L'ESSENCE — HAUTE PARFUMERIE** saat **Registrasi Pelanggan** (`/register/verify-otp`) maupun **Lupa Password** (`/forgot-password/verify-otp`):

- Konfigurasi pada `.env`:
  - `email.protocol = 'smtp'`
  - `email.SMTPHost = 'smtp.gmail.com'`
  - `email.SMTPPort = 587` (`email.SMTPCrypto = 'tls'`, dengan fallback SSL `465` otomatis)
  - `email.SMTPUser` & `email.SMTPPass` (menggunakan 16 karakter *Gmail App Password*)
- Keamanan OTP:
  - Kode OTP disimpan dalam bentuk hash (`bcrypt`) pada tabel `user_otps`, berlaku selama **10 menit**, dibatasi maksimal **5 kali percobaan** salah, serta dilengkapi *cooldown* **45 detik** untuk pengiriman ulang (*Resend OTP*).
