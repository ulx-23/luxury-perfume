<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<div class="container py-4">
    <div class="row g-4">
        <div class="col-lg-3"><?= view('customer/_sidebar') ?></div>
        <div class="col-lg-9">
            <div class="bg-white border rounded-4 p-4 shadow-sm">
                <h1 class="h4 font-serif fw-bold mb-3 pb-2 border-bottom">Pusat Notifikasi</h1>
                <?php if (empty($notifications)): ?>
                    <p class="text-muted small mb-0">Belum ada notifikasi terbaru.</p>
                <?php else: ?>
                    <div class="d-grid gap-2">
                        <?php foreach ($notifications as $n): ?>
                            <div class="border rounded-3 p-3 d-flex justify-content-between align-items-center gap-3">
                                <div>
                                    <div class="fw-bold small"><?= esc($n['title']) ?></div>
                                    <div class="small text-secondary"><?= esc($n['message']) ?></div>
                                    <div class="text-muted mt-1" style="font-size:0.73rem;"><?= date('d M Y H:i', strtotime($n['created_at'])) ?> WIB</div>
                                </div>
                                <?php if (! empty($n['action_url'])): ?>
                                    <a href="<?= menu_href($n['action_url']) ?>" class="btn btn-sm btn-outline-luxury text-nowrap">Buka</a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
