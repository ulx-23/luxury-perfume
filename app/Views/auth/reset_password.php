<?= $this->extend('layouts/auth') ?>
<?= $this->section('content') ?>

<div class="text-center mb-4">
    <div class="lp-eyebrow mb-1">Keamanan Akun</div>
    <h1 class="h3 font-serif fw-bold mb-1">Atur Ulang Password</h1>
    <p class="text-muted small mb-0">Silakan masukkan password baru untuk akun Anda.</p>
</div>

<form action="<?= base_url('reset-password/' . esc($token)) ?>" method="post">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label lp-auth-label" for="resetPassword">Password Baru</label>
        <div class="lp-pw-wrap">
            <input type="password" id="resetPassword" name="password" required minlength="8" class="form-control pe-5" placeholder="Minimal 8 karakter">
            <button type="button" class="lp-pw-toggle" data-toggle-password aria-label="Tampilkan password">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>
    <div class="mb-4">
        <label class="form-label lp-auth-label" for="resetPasswordConfirm">Konfirmasi Password Baru</label>
        <div class="lp-pw-wrap">
            <input type="password" id="resetPasswordConfirm" name="password_confirm" required minlength="8" class="form-control pe-5" placeholder="Ulangi password baru">
            <button type="button" class="lp-pw-toggle" data-toggle-password aria-label="Tampilkan password">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>
    <div class="d-grid">
        <button type="submit" class="btn btn-gold py-2">Simpan Password Baru</button>
    </div>
</form>

<?= $this->endSection() ?>
