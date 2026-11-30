<?= $this->extend('layouts/auth') ?>
<?= $this->section('content') ?>

<div class="text-center mb-4">
    <div class="lp-eyebrow mb-1">Pemulihan Akses</div>
    <h1 class="h3 font-serif fw-bold mb-1">Lupa Password</h1>
    <p class="text-muted small mb-0">Masukkan alamat email terdaftar Anda. Kami akan mengirimkan <strong>6 digit kode OTP</strong> melalui email untuk mengatur ulang password.</p>
</div>

<form action="<?= base_url('forgot-password') ?>" method="post">
    <?= csrf_field() ?>
    <div class="mb-4">
        <label class="form-label lp-auth-label" for="forgotEmail">Email Terdaftar</label>
        <input type="email" id="forgotEmail" name="email" value="<?= old('email') ?>" required autofocus class="form-control" placeholder="nama@email.com">
    </div>
    <div class="d-grid">
        <button type="submit" class="btn btn-luxury py-2">
            <i class="bi bi-shield-lock me-1"></i>Kirim Kode OTP ke Email
        </button>
    </div>
</form>

<div class="text-center mt-4 pt-3 border-top small" style="border-color:#EFECE6 !important;">
    Sudah ingat password Anda? <a href="<?= base_url('login') ?>" class="fw-semibold text-decoration-none" style="color:var(--lp-accent);">Masuk ke Akun</a>
</div>

<?= $this->endSection() ?>
