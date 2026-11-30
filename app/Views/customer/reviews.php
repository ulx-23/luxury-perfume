<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<div class="container py-4">
    <div class="row g-4">
        <div class="col-lg-3"><?= view('customer/_sidebar') ?></div>
        <div class="col-lg-9">
            <!-- Eligible Completed Purchases Waiting for Review -->
            <div class="bg-white border rounded-4 p-4 shadow-sm mb-4">
                <h1 class="h4 font-serif fw-bold mb-3 pb-2 border-bottom">Beri Rating & Ulasan Produk</h1>
                <?php if (empty($pendingItems)): ?>
                    <p class="text-muted small mb-0">Tidak ada produk yang menunggu ulasan. Produk dari pesanan berstatus <strong>Selesai</strong> akan muncul di sini.</p>
                <?php else: ?>
                    <div class="d-grid gap-4">
                        <?php foreach ($pendingItems as $pi): ?>
                            <form action="<?= base_url('account/reviews/submit') ?>" method="post" enctype="multipart/form-data" class="border rounded-3 p-3 bg-light">
                                <?= csrf_field() ?>
                                <input type="hidden" name="order_item_id" value="<?= (int) $pi['id'] ?>">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <img src="<?= media_url($pi['product_image']) ?>" alt="" class="rounded border" style="width:52px;height:58px;object-fit:cover;">
                                    <div>
                                        <div class="fw-bold"><?= esc($pi['product_name']) ?> (<?= esc($pi['variant_name']) ?>)</div>
                                        <div class="small text-muted">Pesanan: <?= esc($pi['order_number']) ?></div>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label small fw-semibold">Rating (1–5) *</label>
                                        <select name="rating" class="form-select form-select-sm" required>
                                            <option value="5">★★★★★ (5 - Sempurna)</option>
                                            <option value="4">★★★★☆ (4 - Sangat Baik)</option>
                                            <option value="3">★★★☆☆ (3 - Cukup)</option>
                                            <option value="2">★★☆☆☆ (2 - Kurang)</option>
                                            <option value="1">★☆☆☆☆ (1 - Buruk)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label small fw-semibold">Judul Singkat</label>
                                        <input type="text" name="title" class="form-control form-control-sm" placeholder="Contoh: Ketahanan luar biasa & original">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-semibold">Upload Foto (Opsional)</label>
                                        <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-semibold">Ulasan Anda *</label>
                                        <textarea name="review_text" rows="2" required minlength="5" class="form-control form-control-sm" placeholder="Ceritakan pengalaman Anda dengan aroma & pengemasan parfum ini..."></textarea>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-sm btn-gold">Kirim Ulasan Terverifikasi</button>
                                    </div>
                                </div>
                            </form>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Submitted Reviews with Edit Option -->
            <div class="bg-white border rounded-4 p-4 shadow-sm">
                <h2 class="h5 font-serif fw-bold mb-3 pb-2 border-bottom">Riwayat Ulasan Saya</h2>
                <?php if (empty($myReviews)): ?>
                    <p class="text-muted small mb-0">Anda belum pernah menulis ulasan produk.</p>
                <?php else: ?>
                    <div class="d-grid gap-3">
                        <?php foreach ($myReviews as $mr): ?>
                            <div class="border rounded-3 p-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <a href="<?= base_url('product/' . esc($mr['product_slug'])) ?>" class="fw-bold"><?= esc($mr['product_name']) ?></a>
                                        <div class="small text-warning">
                                            <?php for ($i = 1; $i <= 5; $i++): ?><i class="bi <?= $i <= (int) $mr['rating'] ? 'bi-star-fill' : 'bi-star' ?>"></i><?php endfor; ?>
                                            <span class="badge bg-secondary ms-2"><?= esc($mr['status']) ?></span>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" data-bs-toggle="collapse" data-bs-target="#editRev<?= (int) $mr['id'] ?>">Edit</button>
                                </div>
                                <p class="small text-secondary mt-2 mb-0"><?= esc($mr['review_text']) ?></p>

                                <div class="collapse mt-3" id="editRev<?= (int) $mr['id'] ?>">
                                    <form action="<?= base_url('account/reviews/submit') ?>" method="post" enctype="multipart/form-data" class="p-3 bg-light border rounded row g-2">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="review_id" value="<?= (int) $mr['id'] ?>">
                                        <div class="col-md-4">
                                            <select name="rating" class="form-select form-select-sm">
                                                <?php for ($r = 5; $r >= 1; $r--): ?>
                                                    <option value="<?= $r ?>" <?= (int) $mr['rating'] === $r ? 'selected' : '' ?>>Rating <?= $r ?>/5</option>
                                                <?php endfor; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-8">
                                            <input type="text" name="title" value="<?= esc($mr['title']) ?>" class="form-control form-control-sm" placeholder="Judul ulasan">
                                        </div>
                                        <div class="col-12">
                                            <textarea name="review_text" rows="2" required class="form-control form-control-sm"><?= esc($mr['review_text']) ?></textarea>
                                        </div>
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-sm btn-luxury">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
