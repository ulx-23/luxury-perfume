<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<div class="container py-4">
    <div class="row g-4">
        <div class="col-lg-3"><?= view('customer/_sidebar') ?></div>
        <div class="col-lg-9">
            <div class="bg-white border rounded-4 p-4 shadow-sm mb-4">
                <h1 class="h4 font-serif fw-bold mb-3 pb-2 border-bottom">Profil Saya & Foto Akun</h1>
                <form action="<?= base_url('account/profile') ?>" method="post" enctype="multipart/form-data" class="row g-3">
                    <?= csrf_field() ?>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" name="full_name" value="<?= esc($user['full_name']) ?>" required class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Email (Terverifikasi)</label>
                        <input type="email" value="<?= esc($user['email']) ?>" disabled class="form-control bg-light">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nomor Telepon / WhatsApp</label>
                        <input type="text" name="phone" value="<?= esc($user['phone']) ?>" required class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Upload Foto Profil (JPG/PNG/WEBP, maks 2MB)</label>
                        <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="form-control">
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-luxury">Simpan Perubahan Profil</button>
                    </div>
                </form>
            </div>

            <div class="bg-white border rounded-4 p-4 shadow-sm">
                <h2 class="h5 font-serif fw-bold mb-3 pb-2 border-bottom">Ganti Password</h2>
                <form action="<?= base_url('account/password') ?>" method="post" class="row g-3">
                    <?= csrf_field() ?>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Password Saat Ini</label>
                        <input type="password" name="current_password" required class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Password Baru (Min. 8 Karakter)</label>
                        <input type="password" name="new_password" required minlength="8" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Ulangi Password Baru</label>
                        <input type="password" name="confirm_password" required minlength="8" class="form-control">
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-outline-luxury">Perbarui Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
