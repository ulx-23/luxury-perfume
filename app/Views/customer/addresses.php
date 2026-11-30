<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<div class="container py-4">
    <div class="row g-4">
        <div class="col-lg-3"><?= view('customer/_sidebar') ?></div>
        <div class="col-lg-9">
            <div class="bg-white border rounded-4 p-4 shadow-sm mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <h1 class="h4 font-serif fw-bold mb-0">Buku Alamat Pengiriman</h1>
                    <button type="button" class="btn btn-sm btn-luxury" data-bs-toggle="collapse" data-bs-target="#formAddAddress">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Alamat Baru
                    </button>
                </div>

                <div class="collapse mb-4" id="formAddAddress">
                    <form action="<?= base_url('account/addresses/save') ?>" method="post" class="p-3 border rounded-3 bg-light row g-3">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" id="addr_id" value="0">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Label Alamat</label>
                            <input type="text" name="label" id="addr_label" value="Rumah" required class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Nama Penerima</label>
                            <input type="text" name="recipient_name" id="addr_recipient" required class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Nomor Telepon</label>
                            <input type="text" name="phone" id="addr_phone" required class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Provinsi</label>
                            <select name="province" id="addr_province" required class="form-select form-select-sm">
                                <option value="">Pilih Provinsi...</option>
                                <?php foreach ($provinces as $prov): ?>
                                    <option value="<?= esc($prov) ?>"><?= esc($prov) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Kabupaten / Kota</label>
                            <input type="text" name="city" id="addr_city" required class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Kecamatan</label>
                            <input type="text" name="district" id="addr_district" required class="form-control form-control-sm">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Desa / Kelurahan</label>
                            <input type="text" name="subdistrict" id="addr_subdistrict" required class="form-control form-control-sm">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Kode Pos</label>
                            <input type="text" name="postal_code" id="addr_postal" required maxlength="5" pattern="[0-9]{5}" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_default" value="1" id="addr_default">
                                <label class="form-check-label small" for="addr_default">Jadikan alamat utama</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Alamat Lengkap</label>
                            <textarea name="full_address" id="addr_full" rows="2" required class="form-control form-control-sm"></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-sm btn-gold">Simpan Alamat</button>
                        </div>
                    </form>
                </div>

                <?php if (empty($addresses)): ?>
                    <p class="text-muted small mb-0">Belum ada alamat pengiriman tersimpan.</p>
                <?php else: ?>
                    <div class="row g-3">
                        <?php foreach ($addresses as $a): ?>
                            <div class="col-md-6">
                                <div class="border rounded-3 p-3 h-100 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="fw-bold"><?= esc($a['label']) ?></span>
                                            <?php if ((int) $a['is_default'] === 1): ?>
                                                <span class="badge bg-dark">Utama</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="small fw-semibold"><?= esc($a['recipient_name']) ?> • <?= esc($a['phone']) ?></div>
                                        <div class="small text-muted mt-1">
                                            <?= esc($a['full_address']) ?>, <?= esc($a['subdistrict']) ?>, <?= esc($a['district']) ?>, <?= esc($a['city']) ?>, <?= esc($a['province']) ?> <?= esc($a['postal_code']) ?>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-2 mt-3 pt-2 border-top">
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 js-edit-addr" data-addr="<?= esc(json_encode($a), 'attr') ?>">Edit</button>
                                        <form action="<?= base_url('account/addresses/delete/' . (int) $a['id']) ?>" method="post" onsubmit="return confirm('Hapus alamat ini?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2">Hapus</button>
                                        </form>
                                    </div>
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

<?= $this->section('scripts') ?>
<script>
document.querySelectorAll('.js-edit-addr').forEach(btn => {
    btn.addEventListener('click', () => {
        const a = JSON.parse(btn.dataset.addr);
        document.getElementById('addr_id').value = a.id;
        document.getElementById('addr_label').value = a.label;
        document.getElementById('addr_recipient').value = a.recipient_name;
        document.getElementById('addr_phone').value = a.phone;
        document.getElementById('addr_province').value = a.province;
        document.getElementById('addr_city').value = a.city;
        document.getElementById('addr_district').value = a.district;
        document.getElementById('addr_subdistrict').value = a.subdistrict;
        document.getElementById('addr_postal').value = a.postal_code;
        document.getElementById('addr_full').value = a.full_address;
        document.getElementById('addr_default').checked = parseInt(a.is_default, 10) === 1;
        new bootstrap.Collapse(document.getElementById('formAddAddress'), { toggle: false }).show();
    });
});
</script>
<?= $this->endSection() ?>
