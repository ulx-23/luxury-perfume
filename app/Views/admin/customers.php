<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form action="<?= base_url('admin/customers') ?>" method="get" class="d-flex gap-2" style="min-width:300px;max-width:440px;">
        <input type="text" name="q" value="<?= esc($q) ?>" class="form-control form-control-sm" placeholder="Cari nama, email, telepon pelanggan...">
        <button type="submit" class="btn btn-sm btn-adm-primary">Cari</button>
        <?php if ($q !== ''): ?>
            <a href="<?= base_url('admin/customers') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
        <?php endif; ?>
    </form>

    <button type="button" class="btn btn-sm btn-adm-gold" onclick="openCustomerModal()">
        <i class="bi bi-person-plus me-1"></i> Tambah Pelanggan
    </button>
</div>

<div class="adm-card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead>
                <tr>
                    <th>Nama Pelanggan</th>
                    <th>Email & Telepon</th>
                    <th>Verifikasi & Daftar</th>
                    <th class="text-center">Pesanan</th>
                    <th class="text-end">Total Belanja Lunas</th>
                    <th>Status</th>
                    <th class="text-end">Aksi CRUD</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($customers as $c): ?>
                    <tr>
                        <td class="fw-bold"><?= esc($c['full_name']) ?></td>
                        <td><?= esc($c['email']) ?><br><span class="text-muted"><?= esc($c['phone'] ?? '-') ?></span></td>
                        <td>
                            <div><?= date('d M Y', strtotime($c['created_at'])) ?></div>
                            <?= ! empty($c['email_verified_at'])
                                ? '<span class="text-success" style="font-size:0.7rem;"><i class="bi bi-patch-check-fill"></i> Email Terverifikasi</span>'
                                : '<span class="text-warning" style="font-size:0.7rem;">Belum Verifikasi OTP</span>' ?>
                        </td>
                        <td class="text-center fw-semibold"><?= (int) $c['orders_count'] ?></td>
                        <td class="text-end fw-bold"><?= format_rupiah($c['total_spent']) ?></td>
                        <td><?= (int) $c['is_active'] === 1 ? '<span class="badge bg-success-subtle text-success border">Aktif</span>' : '<span class="badge bg-danger-subtle text-danger border">Nonaktif</span>' ?></td>
                        <td class="text-end text-nowrap">
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-outline-dark" onclick='openCustomerModal(<?= json_encode($c, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)' title="Edit Data Pelanggan">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </button>
                                <button type="button" class="btn btn-outline-secondary js-toggle-cust"
                                        data-id="<?= (int) $c['id'] ?>"
                                        title="<?= (int) $c['is_active'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?>">
                                    <i class="bi <?= (int) $c['is_active'] === 1 ? 'bi-slash-circle' : 'bi-check-circle' ?>"></i>
                                </button>
                                <button type="button" class="btn btn-outline-danger js-del-cust"
                                        data-id="<?= (int) $c['id'] ?>"
                                        data-name="<?= esc($c['full_name']) ?>"
                                        title="Hapus Pelanggan">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<form action="" method="post" id="custActionForm" class="d-none">
    <?= csrf_field() ?>
</form>

<!-- Modal Create / Edit Customer -->
<div class="modal fade" id="customerCrudModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="<?= base_url('admin/customers/save') ?>" method="post" class="modal-content">
            <?= csrf_field() ?>
            <input type="hidden" name="id" id="cust_id" value="0">
            <div class="modal-header">
                <h5 class="modal-title font-serif fw-bold" id="custModalTitle">Tambah Pelanggan Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Lengkap *</label>
                    <input type="text" name="full_name" id="cust_name" required class="form-control form-control-sm">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Alamat Email *</label>
                    <input type="email" name="email" id="cust_email" required class="form-control form-control-sm">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="phone" id="cust_phone" class="form-control form-control-sm">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Password <span class="text-muted fw-normal" id="cust_pw_hint">(Wajib diisi min. 8 karakter)</span></label>
                    <input type="password" name="password" id="cust_pw" minlength="8" class="form-control form-control-sm">
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="cust_active" checked>
                    <label class="form-check-label small fw-semibold" for="cust_active">Akun Pelanggan Aktif</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-adm-gold px-4">Simpan Pelanggan</button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let custModal = null;
function openCustomerModal(c) {
    const el = document.getElementById('customerCrudModal');
    if (!custModal) custModal = new bootstrap.Modal(el);
    if (c) {
        document.getElementById('custModalTitle').textContent = 'Edit Pelanggan: ' + c.full_name;
        document.getElementById('cust_pw_hint').textContent = '(Kosongkan jika password tidak diubah)';
        document.getElementById('cust_id').value = c.id;
        document.getElementById('cust_name').value = c.full_name || '';
        document.getElementById('cust_email').value = c.email || '';
        document.getElementById('cust_phone').value = c.phone || '';
        document.getElementById('cust_pw').value = '';
        document.getElementById('cust_active').checked = parseInt(c.is_active, 10) === 1;
    } else {
        document.getElementById('custModalTitle').textContent = 'Tambah Pelanggan Baru';
        document.getElementById('cust_pw_hint').textContent = '(Wajib diisi min. 8 karakter)';
        document.getElementById('cust_id').value = 0;
        document.getElementById('cust_name').value = '';
        document.getElementById('cust_email').value = '';
        document.getElementById('cust_phone').value = '';
        document.getElementById('cust_pw').value = '';
        document.getElementById('cust_active').checked = true;
    }
    custModal.show();
}

const custForm = document.getElementById('custActionForm');
const baseUrl = '<?= rtrim(base_url(), '/') ?>/';

document.querySelectorAll('.js-toggle-cust').forEach(btn => {
    btn.addEventListener('click', function () {
        custForm.action = baseUrl + 'admin/customers/toggle/' + this.getAttribute('data-id');
        custForm.submit();
    });
});

document.querySelectorAll('.js-del-cust').forEach(btn => {
    btn.addEventListener('click', function () {
        const id = this.getAttribute('data-id');
        const name = this.getAttribute('data-name');
        Swal.fire({
            icon: 'warning',
            title: 'Hapus Akun Pelanggan?',
            text: 'Hapus pelanggan "' + name + '"?',
            showCancelButton: true,
            confirmButtonColor: '#B42318',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then(res => {
            if (res.isConfirmed) {
                custForm.action = baseUrl + 'admin/customers/delete/' + id;
                custForm.submit();
            }
        });
    });
});
</script>
<?= $this->endSection() ?>
