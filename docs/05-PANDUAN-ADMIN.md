# 5. Panduan Penggunaan Administrator & Super Administrator

---

## 5.1 Masuk ke Portal Admin

1. Buka halaman `/login` dan masuk menggunakan akun staf/admin (contoh: `admin@luxuryperfume.id` / `Admin@123` atau `superadmin@luxuryperfume.id` / `SuperAdmin@123`).
2. Anda akan diarahkan otomatis ke **Dashboard Analitik** (`/admin`).

---

## 5.2 Mengelola Produk & Variasi Ukuran Parfum

1. Buka menu **Katalog & Gudang → Produk & Variasi** (`/admin/products`). Gunakan filter multi-kriteria (Kategori, Merek, Status Aktif, Ketersediaan Stok, dan Pencarian) untuk menemukan koleksi parfum dengan cepat.
2. Klik **Tambah Produk Parfum** untuk mengisi identitas parfum, SKU induk, merek, kategori, konsentrasi (`Extrait de Parfum`, `Eau de Parfum`, `Eau de Toilette`), keluarga aroma (`Fragrance Family`), gender, foto utama & foto hover close-up (`.webp`), serta piramida aroma (**Top Notes**, **Middle Notes**, **Base Notes**), karakter, dan deskripsi ketahanan aroma.
3. Pada tabel **Variasi Ukuran Botol**, tambahkan ukuran (misalnya `30 ml`, `50 ml`, `100 ml`) lengkap dengan SKU variasi, harga normal, harga diskon opsional, berat (gram), dan stok masing-masing. Pilih satu variasi sebagai default.
4. **Aksi Massal (Bulk Actions):** Centang beberapa produk pada daftar tabel lalu pilih aksi massal (**Aktifkan**, **Nonaktifkan**, **Tandai Unggulan**, **Hapus Unggulan**, atau **Hapus Produk Terpilih**) untuk memperbarui banyak parfum sekaligus.

---

## 5.3 Mengelola Gudang & Persediaan Stok

1. Buka menu **Persediaan & Stok** (`/admin/inventory`).
2. Gunakan filter **Stok Menipis** atau **Produk Habis** untuk memantau variasi yang memerlukan restock.
3. Gunakan form **Catat Mutasi Stok** untuk mencatat:
   - `Stok Masuk (+)` saat barang datang dari distributor.
   - `Stok Keluar (-)` untuk keperluan sampel/kerusakan (sistem menolak otomatis bila melebihi stok tersedia).
   - `Penyesuaian Stok Akhir (=)` hasil stock opname.
4. Seluruh perubahan tercatat permanen pada tabel **Riwayat Perubahan Stok**.

---

## 5.4 Memproses Pesanan, Resi & Transaksi COD

1. Buka menu **Manajemen Pesanan** (`/admin/orders`), lalu klik **Detail & Proses** pada pesanan.
2. **Untuk Pesanan Midtrans:** Tunggu hingga status bayar otomatis berubah menjadi `Lunas` melalui webhook resmi, lalu ubah tahapan pesanan ke `Diproses` → `Dikemas` → `Dikirim` (wajib mengisi nama kurir & **Nomor Resi**) → `Diterima` → `Selesai`.
3. **Untuk Pesanan COD:**
   - Konfirmasi pesanan terlebih dahulu dengan mengubah status ke `Diproses`, lalu `Dikemas` dan `Dikirim` beserta nomor resi.
   - Setelah kurir menyerahkan paket dan menyetorkan uang tunai, klik tombol **Tandai Dana COD Telah Lunas** pada kotak kuning *Konfirmasi Penerimaan Dana COD*, kemudian ubah status pesanan menjadi `Selesai`.
4. Klik tombol **Cetak Invoice** di pojok kanan atas untuk mencetak faktur resmi pesanan.

---

## 5.5 Mengelola Website Builder, Tema Global, Media Library & CMS

Menu **Website Management** pada sidebar Admin menyediakan kendali visual menyeluruh tanpa mengubah kode program:

- **Landing Page Builder (`/admin/website/builder`):**
  - **Panel Kiri (*Section Manager*):** Geser (*drag-and-drop*) untuk mengubah urutan section, klik `+ Section` untuk menambahkan komponen baru (*Hero Banner*, *Brand Introduction*, *Featured Categories*, *Product Collection*, *Promotional Banner*, *Brand Collection*, *Fragrance Guide & Notes*, *Testimonials*, *Journal*, *Newsletter*, atau *Custom Content*), duplikasi, sembunyikan, atau hapus section.
  - **Panel Tengah (*Live Preview*):** Uji tampilan pada mode **Desktop**, **Tablet**, dan **Mobile** lengkap dengan pengatur **Zoom**. Klik langsung section pada kanvas preview untuk mengeditnya.
  - **Panel Kanan (*Settings Editor*):** Ubah konten, gambar (terintegrasi **Media Library**), tata letak, warna, serta visibilitas responsif per perangkat.
  - **Alur Publikasi Aman:** Klik **Save Draft** untuk menyimpan perubahan sementara tanpa mengubah tampilan publik, klik **Publish** untuk menayangkan ke pengunjung sekaligus menyimpan snapshot versi otomatis, atau buka **Revisi** untuk melakukan **Restore ke Draft** dari versi sebelumnya.
- **Theme & Appearance (`/admin/website/theme`):** Atur 13 token warna (Color Picker + HEX), kombinasi font serif/sans-serif, ukuran teks, lebar kontainer, spasi section, border radius, dan gaya tombol CTA global.
- **Header & Footer Settings (`/admin/website/header` & `/admin/website/footer`):** Kelola 5 slot logo (utama, mobile, alternatif, simbol kecil, favicon), visibilitas Search/Wishlist/Cart/Akun, efek sticky/transparan, serta bangun kolom navigasi footer secara dinamis melalui **Dynamic Column Builder**.
- **Popup & Announcement (`/admin/website/popups`):** Kelola beberapa pesan promo bergilir pada Announcement Bar beserta jadwal tayang, serta atur **Promotional Popup** (*Welcome Discount*, *Newsletter*, *Campaign*) dengan pengaturan delay & frekuensi non-intrusif.
- **Navigation Management (`/admin/menus`):** Buat menu utama maupun **Submenu** bertingkat dengan pemilih cepat ke Kategori, Brand, Produk, Artikel Jurnal, atau Halaman CMS.
- **Media Library (`/admin/website/media`):** Unggah banyak gambar sekaligus dengan konversi otomatis ke `.webp`, kelola *alt text* SEO, cari/filter aset, dengan proteksi otomatis agar gambar yang sedang dipakai section aktif tidak terhapus secara tidak sengaja.
- **SEO Settings (`/admin/website/seo`):** Atur meta title, meta description, kata kunci, gambar Open Graph, direktif robots, dan pratinjau langsung hasil pencarian Google.

---

## 5.6 Mengekspor Laporan & Fitur Khusus Super Admin

- **Pusat Laporan (`/admin/reports`):** Pilih salah satu dari **9 jenis laporan**, tentukan rentang tanggal dan filter metode pembayaran, lalu klik **Export PDF**, **Export Excel**, atau **Cetak**.
- **Super Administrator (`/admin/staff` & `/admin/system`):**
  - Tambah/nonaktifkan akun Admin, Staf Pesanan, Staf Gudang, dan Staf Pengiriman.
  - Atur hak akses setiap role melalui **Matriks Role & Permission**.
  - Pantau **Audit Log** seluruh aktivitas admin dan unduh salinan cadangan penuh database melalui tombol **Download Backup Database (.SQL)**.
