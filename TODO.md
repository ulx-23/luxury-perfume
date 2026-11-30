# TODO — DYNAMIC LANDING PAGE MANAGEMENT SYSTEM (L'ESSENCE)

## Pre-Coding Audit
- [x] Audit struktur project CodeIgniter 4, rute, controller, dan helper.
- [x] Audit `HomeController`, `storefront/home.php`, dan `layouts/storefront.php`.
- [x] Audit `layouts/admin.php`, `SettingController`, dan `CmsController`.
- [x] Audit tabel database MySQL & matriks RBAC `permissions`.
- [x] Susun rencana integrasi non-destruktif berbasis komponen modular.

## Phase 1 — Database & Arsitektur CMS
- [x] Buat migrasi `2026-11-30-000008_CreateDynamicLandingPageCms.php` (`landing_pages`, `landing_page_sections`, `website_themes`, `landing_page_revisions`, `media_library`, `announcements`, `promotional_popups` + permission `manage_landing_page`).
- [x] Buat Model CMS (`LandingPageModel`, `LandingPageSectionModel`, `LandingPageRevisionModel`, `WebsiteThemeModel`, `MediaLibraryModel`, `AnnouncementModel`, `PromotionalPopupModel`).
- [x] Buat Service inti (`ThemeService`, `LandingPageService`, `HtmlSanitizerService`) dan Seeder `LandingPageCmsSeeder`.

## Phase 2 & 3 — Landing Page Builder UI & Section Management
- [x] Bangun 11 komponen view modular di `app/Views/landing/sections/*.php`.
- [x] Bangun halaman 3-panel **Landing Page Builder** (`/admin/website/builder`) dengan drag-and-drop urutan section, tambah/edit/duplikasi/reset/hapus/toggle section, dan form konfigurasi spesifik per jenis section.

## Phase 4 — Global Theme Settings
- [x] Bangun halaman **Theme & Appearance** (`/admin/website/theme`) untuk 13 token warna, tipografi, ukuran font, spasi layout, radius, dan gaya tombol, terhubung ke variabel CSS global.

## Phase 5 — Header, Footer, Navigation, Popup & SEO
- [x] Tambahkan grup menu **WEBSITE MANAGEMENT** lengkap di sidebar Admin.
- [x] Bangun **Header Settings** (multi-logo, toggle ikon, sticky/transparansi, warna header) & rotasi multi-announcement.
- [x] Bangun **Footer Settings** (logo, kontak, sosial media, badge pembayaran, info pengiriman, kolom tautan dinamis).
- [x] Tingkatkan **Navigation Management** (dukungan submenu bertingkat & pemilih cepat Kategori/Brand/Produk/Artikel/Halaman).
- [x] Bangun **Popup & Announcement** serta **SEO Settings**.

## Phase 6 — Media Library
- [x] Bangun `MediaLibraryController` (`/admin/website/media` + modal picker JSON API) dengan multi-upload, validasi MIME/dimensi, optimasi WebP, rename, alt text, filter, dan proteksi gambar yang sedang dipakai section aktif.

## Phase 7, 8 & 9 — Live Preview, Draft, Publish, Revisions & Public Renderer
- [x] Implementasikan *Save Draft*, *Live Preview* (Desktop/Tablet/Mobile + Zoom), *Publish*, *Unpublish*, dan *Revision History / Restore*.
- [x] Hubungkan renderer publik homepage, header, footer, dan popup promosi dengan sistem cache & auto-invalidation.

## Phase 10 — QA, Security & Dokumentasi
- [x] Uji fungsional 20 Acceptance Criteria, keamanan upload & sanitasi XSS, serta regresi penuh transaksi Midtrans/COD.
- [x] Perbarui `DEVELOPMENT-STATUS.md`, `TODO.md`, `README.md`, dokumentasi `docs/`, dan ekspor `database/luxury_perfume.sql`.
