<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<div class="container-luxury py-4 py-lg-5">
    <div class="row g-4">
        <div class="col-lg-3"><?= view('customer/_sidebar') ?></div>
        <div class="col-lg-9">
            <div class="bg-white border rounded-1 p-4 p-lg-5">
                <div class="lp-eyebrow mb-1">Account Security</div>
                <h1 class="h3 font-serif mb-4 pb-2 border-bottom">Change Password</h1>
                <form action="<?= base_url('account/password') ?>" method="post" class="row g-3" style="max-width:560px;">
                    <?= csrf_field() ?>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Password Saat Ini *</label>
                        <input type="password" name="current_password" required class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Password Baru (Min. 8 Karakter) *</label>
                        <input type="password" name="new_password" required minlength="8" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Konfirmasi Password Baru *</label>
                        <input type="password" name="confirm_password" required minlength="8" class="form-control">
                    </div>
                    <div class="col-12 pt-2">
                        <button type="submit" class="btn btn-luxury">Simpan Password Baru</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
