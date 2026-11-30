<?= $this->extend('layouts/auth') ?>

<?= $this->section('styles') ?>
<style>
    .lp-otp-grid {
        display: flex;
        justify-content: center;
        gap: 0.55rem;
    }
    .lp-otp-digit {
        width: 48px;
        height: 56px;
        text-align: center;
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 1.65rem;
        font-weight: 700;
        color: #151515;
        background-color: #FCFBF9;
        border: 1.5px solid #D8D1C5;
        border-radius: 4px;
        transition: all 0.18s ease;
    }
    .lp-otp-digit:focus {
        outline: none;
        background-color: #FFFFFF;
        border-color: var(--lp-accent, #C6A36B);
        box-shadow: 0 0 0 3px rgba(198, 163, 107, 0.18);
        transform: translateY(-1px);
    }
    @media (max-width: 420px) {
        .lp-otp-digit {
            width: 42px;
            height: 50px;
            font-size: 1.45rem;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$isRegister = ($purpose ?? 'register') === 'register';
?>
<div class="text-center mb-4">
    <div class="lp-eyebrow mb-1"><?= $isRegister ? 'Verifikasi Email Pendaftaran' : 'Verifikasi Pemulihan Akses' ?></div>
    <h1 class="h3 font-serif fw-bold mb-2">Masukkan Kode OTP</h1>
    <p class="text-muted small mb-0">
        Kami telah mengirimkan 6 digit kode verifikasi ke<br>
        <strong class="text-dark"><?= esc($maskedEmail ?? $email ?? '') ?></strong>
    </p>
</div>

<form action="<?= esc($verifyUrl) ?>" method="post" id="lpOtpVerifyForm">
    <?= csrf_field() ?>
    <input type="hidden" name="otp_code" id="lpOtpCombined" value="">

    <div class="lp-otp-grid mb-4" aria-label="6 Digit Kode OTP">
        <?php for ($i = 0; $i < 6; $i++): ?>
            <input type="text"
                   inputmode="numeric"
                   pattern="[0-9]*"
                   maxlength="1"
                   autocomplete="<?= $i === 0 ? 'one-time-code' : 'off' ?>"
                   class="lp-otp-digit"
                   data-otp-idx="<?= $i ?>"
                   <?= $i === 0 ? 'autofocus' : '' ?>
                   aria-label="Digit OTP <?= $i + 1 ?>">
        <?php endfor; ?>
    </div>

    <div class="d-grid">
        <button type="submit" class="btn btn-luxury py-2" id="lpOtpSubmitBtn">
            <?= $isRegister ? 'Verifikasi & Aktifkan Akun' : 'Verifikasi Kode OTP' ?>
        </button>
    </div>
</form>

<div class="text-center mt-4 pt-3 border-top small" style="border-color:#EFECE6 !important;">
    <div class="text-muted mb-2">Belum menerima email kode OTP?</div>
    <form action="<?= esc($resendUrl) ?>" method="post" class="d-inline">
        <?= csrf_field() ?>
        <button type="submit" id="lpResendOtpBtn" class="btn btn-sm btn-outline-dark px-3 py-1" disabled>
            <i class="bi bi-envelope-arrow-up me-1"></i>Kirim Ulang OTP (<span id="lpOtpCountdown">45</span>d)
        </button>
    </form>
    <div class="mt-3">
        <a href="<?= esc($backUrl ?? base_url('login')) ?>" class="small text-decoration-none" style="color:var(--lp-accent);">
            <?= esc($backLabel ?? 'Kembali') ?>
        </a>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    const digits = Array.from(document.querySelectorAll('.lp-otp-digit'));
    const hidden = document.getElementById('lpOtpCombined');
    const form = document.getElementById('lpOtpVerifyForm');

    function syncCombined() {
        hidden.value = digits.map(d => d.value.replace(/[^0-9]/g, '')).join('');
    }

    digits.forEach((input, idx) => {
        input.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '').slice(-1);
            syncCombined();
            if (this.value && idx < digits.length - 1) {
                digits[idx + 1].focus();
                digits[idx + 1].select();
            }
        });

        input.addEventListener('keydown', function (e) {
            if (e.key === 'Backspace' && !this.value && idx > 0) {
                digits[idx - 1].focus();
                digits[idx - 1].value = '';
                syncCombined();
            } else if (e.key === 'ArrowLeft' && idx > 0) {
                digits[idx - 1].focus();
            } else if (e.key === 'ArrowRight' && idx < digits.length - 1) {
                digits[idx + 1].focus();
            }
        });

        input.addEventListener('paste', function (e) {
            e.preventDefault();
            const pasted = ((e.clipboardData || window.clipboardData).getData('text') || '').replace(/[^0-9]/g, '').slice(0, 6);
            if (!pasted) return;
            pasted.split('').forEach((ch, i) => {
                if (digits[i]) digits[i].value = ch;
            });
            syncCombined();
            const focusIdx = Math.min(pasted.length, digits.length - 1);
            digits[focusIdx]?.focus();
        });
    });

    form?.addEventListener('submit', function (e) {
        syncCombined();
        if (hidden.value.length !== 6) {
            e.preventDefault();
            const emptyInput = digits.find(d => !d.value) || digits[0];
            emptyInput?.focus();
            alert('Mohon lengkapi ke-6 digit kode OTP terlebih dahulu.');
        }
    });

    // Resend Cooldown Timer (45s)
    let remaining = 45;
    const cdSpan = document.getElementById('lpOtpCountdown');
    const resendBtn = document.getElementById('lpResendOtpBtn');
    const timer = setInterval(() => {
        remaining--;
        if (remaining <= 0) {
            clearInterval(timer);
            if (resendBtn) {
                resendBtn.disabled = false;
                resendBtn.innerHTML = '<i class="bi bi-envelope-arrow-up me-1"></i>Kirim Ulang Kode OTP';
            }
        } else if (cdSpan) {
            cdSpan.textContent = String(remaining);
        }
    }, 1000);
})();
</script>
<?= $this->endSection() ?>
