<?php
$storeName = $siteSettings['store_name'] ?? 'L\'ESSENCE';
$tagline   = $siteSettings['store_tagline'] ?? 'HAUTE PARFUMERIE';
$pageTitle = $metaTitle ?? ('Autentikasi | ' . $storeName . ' — ' . $tagline);
$pageDesc  = $metaDescription ?? ($siteSettings['seo_default_description'] ?? '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle) ?></title>
    <meta name="description" content="<?= esc($pageDesc) ?>">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <meta name="csrf-header" content="<?= config('Security')->headerName ?>">
    <meta name="base-url" content="<?= base_url() ?>">
    <link rel="icon" href="<?= media_url($siteSettings['favicon'] ?? 'uploads/logos/favicon.svg') ?>">

    <!-- Typography: Cormorant Garamond / Playfair Display + Inter / Manrope -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Inter:wght@400;500;600;700&family=Manrope:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 + Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/storefront.css') ?>" rel="stylesheet">

    <style>
        :root {
            --lp-primary: <?= esc($siteSettings['primary_color'] ?? '#151515') ?>;
            --lp-secondary: <?= esc($siteSettings['secondary_color'] ?? '#F8F6F2') ?>;
            --lp-accent: <?= esc($siteSettings['accent_color'] ?? '#C6A36B') ?>;
            --lp-font-heading: '<?= esc($siteSettings['font_heading'] ?? 'Cormorant Garamond') ?>', Georgia, serif;
            --lp-font-body: '<?= esc($siteSettings['font_body'] ?? 'Inter') ?>', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        body.lp-auth-body {
            background-color: var(--lp-secondary, #F8F6F2);
            background-image: radial-gradient(circle at 50% 0%, rgba(198, 163, 107, 0.09) 0%, transparent 62%);
            color: var(--lp-primary, #151515);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }
        .lp-auth-shell {
            width: 100%;
            max-width: <?= esc($authMaxWidth ?? '460px') ?>;
        }
        .lp-auth-card {
            background: #FFFFFF;
            border: 1px solid #E7E2DA;
            border-top: 3px solid var(--lp-accent, #C6A36B);
            padding: 2.5rem 2.25rem;
            box-shadow: 0 20px 50px rgba(21, 21, 21, 0.06);
        }
        @media (max-width: 575.98px) {
            .lp-auth-card {
                padding: 2rem 1.5rem;
            }
        }
        .lp-auth-label {
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #38291F;
            margin-bottom: 0.45rem;
        }
        .lp-auth-card .form-control {
            border-radius: 2px;
            border-color: #DED8CE;
            padding: 0.68rem 0.9rem;
            font-size: 0.92rem;
            background-color: #FCFBF9;
        }
        .lp-auth-card .form-control:focus {
            background-color: #FFFFFF;
            border-color: var(--lp-accent, #C6A36B);
            box-shadow: 0 0 0 3px rgba(198, 163, 107, 0.15);
        }
        .lp-pw-wrap {
            position: relative;
        }
        .lp-pw-toggle {
            position: absolute;
            top: 50%;
            right: 0.65rem;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: #77736E;
            padding: 0.25rem 0.4rem;
            line-height: 1;
        }
        .lp-pw-toggle:hover {
            color: var(--lp-primary, #151515);
        }
    </style>
    <?= $this->renderSection('styles') ?>
</head>
<body class="lp-auth-body">

    <main class="lp-auth-shell">
        <div class="lp-auth-card">
            <!-- Brand Mark Inside Card -->
            <div class="text-center mb-4 pb-3 border-bottom" style="border-color:#EFECE6 !important;">
                <a href="<?= base_url() ?>" class="d-inline-block text-decoration-none" aria-label="<?= esc($storeName) ?>">
                    <?php if (! empty($siteSettings['logo_header'])): ?>
                        <img src="<?= media_url($siteSettings['logo_header']) ?>" alt="<?= esc($storeName) ?>" style="height: 44px; width: auto;">
                    <?php else: ?>
                        <div class="font-serif fw-bold fs-3 lh-1 text-dark" style="letter-spacing:0.16em;"><?= esc($storeName) ?></div>
                        <div class="lp-eyebrow mt-1" style="font-size:0.58rem;letter-spacing:0.28em;"><?= esc($tagline) ?></div>
                    <?php endif; ?>
                </a>
            </div>

            <!-- Flash Notifications Inside Card -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 rounded-1 small py-2 px-3 mb-3" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 rounded-1 small py-2 px-3 mb-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('warning')): ?>
                <div class="alert alert-warning alert-dismissible fade show border-0 rounded-1 small py-2 px-3 mb-3" role="alert">
                    <i class="bi bi-info-circle-fill me-2"></i><?= esc(session()->getFlashdata('warning')) ?>
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>

            <div class="text-center mt-4 pt-2">
                <a href="<?= base_url() ?>" class="small text-muted text-decoration-none">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
                </a>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = btn.parentElement.querySelector('input');
                var icon = btn.querySelector('i');
                if (!input) return;
                if (input.type === 'password') {
                    input.type = 'text';
                    if (icon) { icon.classList.replace('bi-eye', 'bi-eye-slash'); }
                } else {
                    input.type = 'password';
                    if (icon) { icon.classList.replace('bi-eye-slash', 'bi-eye'); }
                }
            });
        });
    </script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
