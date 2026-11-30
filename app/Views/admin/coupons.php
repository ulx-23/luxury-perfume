<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="bg-white border rounded-3 p-4">
            <h2 class="h6 fw-bold mb-3 pb-2 border-bottom">Tambah / Edit Voucher Diskon</h2>
            <form action="<?= base_url('admin/coupons/save') ?>" method="post" class="d-grid gap-2">
                <?= csrf_field() ?>
                <input type="hidden" name="id" id="cp_id" value="0">
                <div class="row g-2">
                    <div class="col-5">
                        <label class="form-label small fw-semibold mb-1">Kode *</label>
                        <input type="text" name="code" id="cp_code" required class="form-control form-control-sm text-uppercase" placeholder="PROMO20">
                    </div>
                    <div class="col-7">
                        <label class="form-label small fw-semibold mb-1">Nama Promo *</label>
                        <input type="text" name="name" id="cp_name" required class="form-control form-control-sm">
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">Tipe Potongan</label>
                        <select name="discount_type" id="cp_type" class="form-select form-select-sm">
                            <option value="percentage">Persentase (%)</option>
                            <option value="fixed">Nominal (Rp)</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">Nilai Diskon *</label>
                        <input type="number" step="0.01" name="discount_value" id="cp_val" required class="form-control form-control-sm">
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">Min. Belanja (Rp)</label>
                        <input type="number" name="min_purchase" id="cp_min" value="0" class="form-control form-control-sm">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">Maks. Potongan</label>
                        <input type="number" name="max_discount" id="cp_max" class="form-control form-control-sm" placeholder="Opsional">
                    </div>
                </div>
                <div>
                    <label class="form-label small fw-semibold mb-1">Khusus Kategori (Opsional)</label>
                    <select name="category_id" id="cp_cat" class="form-select form-select-sm">
                        <option value="">Berlaku Semua Kategori</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int) $cat['id'] ?>"><?= esc($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">Batas Total Kuota</label>
                        <input type="number" name="usage_limit" id="cp_limit" class="form-control form-control-sm" placeholder="Tanpa batas">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">Batas / Pelanggan</label>
                        <input type="number" name="usage_limit_per_user" id="cp_user_limit" value="1" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">Mulai Berlaku</label>
                        <input type="datetime-local" name="start_date" id="cp_start" value="<?= date('Y-m-d\T00:00') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">Tanggal Berakhir</label>
                        <input type="datetime-local" name="end_date" id="cp_end" value="<?= date('Y-m-d\T23:59', strtotime('+60 days')) ?>" class="form-control form-control-sm">
                    </div>
                </div>
                <div>
                    <label class="form-label small fw-semibold mb-1">Keterangan</label>
                    <textarea name="description" id="cp_desc" rows="2" class="form-control form-control-sm"></textarea>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="cp_active" checked>
                    <label class="form-check-label small" for="cp_active">Voucher Aktif</label>
                </div>
                <button type="submit" class="btn btn-dark btn-sm py-2">Simpan Voucher</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="bg-white border rounded-3 p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr><th>Kode</th><th>Nama & Syarat</th><th>Potongan</th><th>Pemakaian</th><th>Status</th><th class="text-end">Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($coupons as $c): ?>
                            <tr>
                                <td><span class="badge bg-dark fs-6"><?= esc($c['code']) ?></span></td>
                                <td>
                                    <strong><?= esc($c['name']) ?></strong><br>
                                    <span class="text-muted">Min. <?= format_rupiah($c['min_purchase']) ?> • s/d <?= date('d M Y', strtotime($c['end_date'])) ?></span>
                                </td>
                                <td><?= $c['discount_type'] === 'percentage' ? ((float) $c['discount_value'] . '%') : format_rupiah($c['discount_value']) ?></td>
                                <td><?= (int) $c['used_count'] ?> / <?= $c['usage_limit'] ?? '∞' ?></td>
                                <td><?= (int) $c['is_active'] === 1 ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' ?></td>
                                <td class="text-end text-nowrap">
                                    <button type="button" class="btn btn-sm btn-outline-dark py-0 px-2 js-edit-cp" data-item="<?= esc(json_encode($c), 'attr') ?>">Edit</button>
                                    <form action="<?= base_url('admin/coupons/delete/' . (int) $c['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus kupon ini?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
document.querySelectorAll('.js-edit-cp').forEach(btn => {
    btn.addEventListener('click', () => {
        const c = JSON.parse(btn.dataset.item);
        document.getElementById('cp_id').value = c.id;
        document.getElementById('cp_code').value = c.code;
        document.getElementById('cp_name').value = c.name;
        document.getElementById('cp_type').value = c.discount_type;
        document.getElementById('cp_val').value = c.discount_value;
        document.getElementById('cp_min').value = c.min_purchase;
        document.getElementById('cp_max').value = c.max_discount || '';
        document.getElementById('cp_cat').value = c.category_id || '';
        document.getElementById('cp_limit').value = c.usage_limit || '';
        document.getElementById('cp_user_limit').value = c.usage_limit_per_user;
        document.getElementById('cp_desc').value = c.description || '';
        document.getElementById('cp_active').checked = parseInt(c.is_active, 10) === 1;
    });
});
</script>
<?= $this->endSection() ?>
