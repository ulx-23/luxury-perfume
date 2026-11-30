<?php $this->setVar('authMaxWidth', '560px'); ?>
<?= $this->extend('layouts/auth') ?>
<?= $this->section('content') ?>

<div class="text-center mb-4">
    <div class="lp-eyebrow mb-1">Privilège Member</div>
    <h1 class="h3 font-serif fw-bold mb-1">Registrasi Pelanggan</h1>
    <p class="text-muted small mb-0">Lengkapi data Anda. Kode verifikasi OTP 6 digit akan dikirimkan langsung ke email Anda.</p>
</div>

<form action="<?= base_url('register') ?>" method="post">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label lp-auth-label" for="regFullName">Nama Lengkap</label>
        <input type="text" id="regFullName" name="full_name" value="<?= old('full_name') ?>" required minlength="3" class="form-control" placeholder="Masukkan nama lengkap Anda">
    </div>
    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <label class="form-label lp-auth-label" for="regEmail">Alamat Email</label>
            <input type="email" id="regEmail" name="email" value="<?= old('email') ?>" required class="form-control" placeholder="nama@email.com">
        </div>
        <div class="col-md-6">
            <label class="form-label lp-auth-label" for="regPhone">Nomor Telepon / WhatsApp</label>
            <input type="text" id="regPhone" name="phone" value="<?= old('phone') ?>" required class="form-control" placeholder="0812xxxxxxxx">
        </div>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <label class="form-label lp-auth-label" for="regPassword">Password (Min. 8 Karakter)</label>
            <div class="lp-pw-wrap">
                <input type="password" id="regPassword" name="password" required minlength="8" class="form-control pe-5" placeholder="••••••••">
                <button type="button" class="lp-pw-toggle" data-toggle-password aria-label="Tampilkan password">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>
        <div class="col-md-6">
            <label class="form-label lp-auth-label" for="regPasswordConfirm">Konfirmasi Password</label>
            <div class="lp-pw-wrap">
                <input type="password" id="regPasswordConfirm" name="password_confirm" required minlength="8" class="form-control pe-5" placeholder="••••••••">
                <button type="button" class="lp-pw-toggle" data-toggle-password aria-label="Tampilkan password">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>
    </div>

    <div class="d-grid">
        <button type="submit" class="btn btn-gold py-2">Buat Akun Pelanggan</button>
    </div>
</form>

<div class="text-center mt-4 pt-3 border-top small" style="border-color:#EFECE6 !important;">
    Sudah memiliki akun? <a href="<?= base_url('login') ?>" class="fw-semibold text-decoration-none" style="color:var(--lp-accent);">Masuk di sini</a>
</div>

<?= $this->endSection() ?>
