<?= $this->extend('layouts/auth') ?>
<?= $this->section('content') ?>

<div class="text-center mb-4">
    <div class="lp-eyebrow mb-1">Autentikasi Akun</div>
    <h1 class="h3 font-serif fw-bold mb-1">Masuk ke Akun Anda</h1>
    <p class="text-muted small mb-0">Masuk untuk berbelanja, melacak pesanan, atau mengelola toko.</p>
</div>

<form action="<?= base_url('login') ?>" method="post">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label lp-auth-label" for="loginEmail">Alamat Email</label>
        <input type="email" id="loginEmail" name="email" value="<?= old('email') ?>" required autofocus class="form-control" placeholder="nama@email.com">
    </div>

    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <label class="form-label lp-auth-label mb-0" for="loginPassword">Password</label>
            <a href="<?= base_url('forgot-password') ?>" class="small text-decoration-none" style="color:var(--lp-accent);font-size:0.78rem;">Lupa password?</a>
        </div>
        <div class="lp-pw-wrap">
            <input type="password" id="loginPassword" name="password" required class="form-control pe-5" placeholder="••••••••">
            <button type="button" class="lp-pw-toggle" data-toggle-password aria-label="Tampilkan password">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>

    <div class="d-grid">
        <button type="submit" class="btn btn-luxury py-2">Masuk Sekarang</button>
    </div>
</form>

<div class="text-center mt-4 pt-3 border-top small" style="border-color:#EFECE6 !important;">
    Belum memiliki akun pelanggan? <a href="<?= base_url('register') ?>" class="fw-semibold text-decoration-none" style="color:var(--lp-accent);">Daftar Gratis</a>
</div>

<?= $this->endSection() ?>
