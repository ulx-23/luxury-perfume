# 3. Dokumentasi API Internal & Webhook Midtrans

---

## 3.1 Endpoint Webhook Midtrans

- **URL:** `POST /webhook/midtrans`
- **Content-Type:** `application/json`
- **CSRF Filter:** Dikecualikan khusus untuk path `webhook/*` karena request berasal dari server Midtrans; diamankan dengan validasi kriptografi **SHA-512 Signature Key**, pengecekan nominal, dan **Rate Limiting** (`60 req/menit`).

### Rumus Validasi Signature Key

Sistem menghitung signature pembanding di server menggunakan `hash_equals`:

```text
signature_key = SHA512(order_id + status_code + gross_amount + server_key)
```

Apabila `signature_key` tidak cocok, sistem mencatat percobaan tersebut ke tabel `payment_notifications` (`is_signature_valid = 0`) dan `audit_logs`, lalu menolak request dengan HTTP `403 Forbidden`.

### Mekanisme Idempotency (Anti Pemrosesan Ganda)

Setiap notifikasi menghasilkan `idempotency_key` unik berbasis hash dari kombinasi `(order_id, transaction_id, transaction_status, fraud_status, status_code, gross_amount)`.
- Jika Midtrans mengirim ulang notifikasi yang sama, sistem mendeteksi `is_processed = 1` pada `payment_notifications` dan mengembalikan HTTP `200 OK` (`"idempotent": true`) tanpa mengurangi stok atau mencatat histori ganda.

### Pemetaan Status Transaksi Midtrans

| `transaction_status` Midtrans | `payment_status` Sistem | `order_status` Sistem | Aksi Stok Reservasi |
|---|---|---|---|
| `capture` (`fraud_status=accept`) | `paid` | `payment_success` | `commitOrderReservation()` (permanen, tanpa pengurangan ganda) |
| `settlement` | `paid` | `payment_success` | `commitOrderReservation()` |
| `pending` | `pending` | `awaiting_payment` | Tetap dalam reservasi aktif hingga kedaluwarsa |
| `deny` | `failed` | `cancelled` | `releaseOrderStockInternal()` (kembalikan stok) |
| `expire` | `expired` | `cancelled` | `releaseOrderStockInternal()` (kembalikan stok) |
| `cancel` | `cancelled` | `cancelled` | `releaseOrderStockInternal()` (kembalikan stok) |
| `refund` / `partial_refund` | `refunded` | `cancelled` | `releaseOrderStockInternal()` (kembalikan stok) |

### Contoh Payload JSON Webhook

```json
{
  "transaction_time": "2026-11-30 10:15:00",
  "transaction_status": "settlement",
  "transaction_id": "9b81e2c4-1122-4a33-9988-776655443322",
  "status_message": "midtrans payment notification",
  "status_code": "200",
  "signature_key": "<sha512_hash>",
  "payment_type": "bca_va",
  "order_id": "LP-20261130-A1B2C",
  "gross_amount": "2150000.00",
  "fraud_status": "accept"
}
```

---

## 3.2 Endpoint AJAX Internal Storefront

Seluruh endpoint POST internal wajib menyertakan header `X-CSRF-TOKEN` (otomatis ditangani oleh `public/assets/js/storefront.js`):

| Method & Path | Fungsi |
|---|---|
| `GET /api/search/suggest?q=...` | Mengembalikan saran pencarian instan (produk parfum, merek, dan fragrance notes) |
| `GET /api/product/quick-view/(:num)` | Merender konten HTML interaktif untuk Quick View Modal beserta pemilih ukuran |
| `GET /cart/mini` | Merender isi terbaru Slide-out Mini Cart Drawer secara dinamis |
| `GET /sitemap.xml` | Menghasilkan XML Sitemap SEO dinamis untuk mesin pencari |
| `POST /cart/add` | Menambah variasi parfum ke keranjang dengan validasi stok aktif |
| `POST /cart/update` | Mengubah kuantitas item keranjang |
| `POST /cart/remove` | Menghapus item dari keranjang |
| `POST /cart/coupon` | Memvalidasi dan menerapkan kode voucher diskon |
| `POST /cart/shipping` | Menghitung estimasi ongkos kirim berdasarkan provinsi & berat |
| `POST /checkout/quote` | Menghitung ongkir, kelayakan wilayah/nominal COD, biaya COD, dan total tagihan secara real-time |
| `POST /account/wishlist/toggle` | Menyimpan atau menghapus produk dari daftar wishlist pelanggan |

---

## 3.3 Endpoint Internal Landing Page Builder & Media Library (Admin RBAC + CSRF)

Seluruh endpoint di bawah ini dilindungi filter `adminauth:manage_landing_page` dan token CSRF (`X-CSRF-TOKEN`):

| Method & Path | Fungsi |
|---|---|
| `GET /admin/website/preview?mode=draft` | Merender pratinjau halaman utama (Draft/Staged) secara terisolasi khusus Admin |
| `POST /admin/website/builder/stage-preview` | Menyinkronkan perubahan real-time dari editor ke sesi pratinjau tanpa menyentuh database publik |
| `POST /admin/website/builder/save-draft` | Menyimpan konfigurasi seluruh section ke kolom `draft_sections_json` |
| `POST /admin/website/builder/publish` | Mempublikasikan section ke tabel `landing_page_sections`, mencatat versi `landing_page_revisions`, dan menghapus cache |
| `POST /admin/website/builder/unpublish` | Mengubah status halaman landing menjadi `unpublished` |
| `POST /admin/website/builder/restore/(:num)` | Memulihkan snapshot versi sebelumnya dari `landing_page_revisions` |
| `GET /admin/website/media/list` | Mengambil daftar aset Media Library dalam format JSON untuk modal pemilih gambar |
| `POST /admin/website/media/upload` | Multi-upload gambar aman dengan konversi otomatis ke `.webp` |
| `POST /admin/website/media/update/(:num)` | Memperbarui nama file aman dan *alt text* aset media |
| `POST /admin/website/media/delete/(:num)` | Menghapus aset media (mengembalikan `409 Conflict` jika masih digunakan section aktif) |
