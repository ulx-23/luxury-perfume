<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="row g-4 mb-4">
    <!-- Staff / Admin Form (Create & Update) -->
    <div class="col-lg-4">
        <div class="adm-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                <div>
                    <div class="adm-eyebrow">RBAC Staff Account</div>
                    <h2 class="h6 font-serif fw-bold mb-0" id="st_form_title">Tambah Akun Admin / Staf</h2>
                </div>
                <button type="button" class="btn btn-xs btn-outline-secondary btn-sm py-0 px-2" onclick="resetStaffForm()">+ Baru</button>
            </div>
            <form action="<?= base_url('admin/staff/save') ?>" method="post" class="d-grid gap-2">
                <?= csrf_field() ?>
                <input type="hidden" name="id" id="st_id" value="0">
                <div>
                    <label class="form-label small fw-semibold mb-1">Nama Lengkap *</label>
                    <input type="text" name="full_name" id="st_name" required class="form-control form-control-sm">
                </div>
                <div>
                    <label class="form-label small fw-semibold mb-1">Email Login *</label>
                    <input type="email" name="email" id="st_email" required class="form-control form-control-sm">
                </div>
                <div>
                    <label class="form-label small fw-semibold mb-1">Nomor Telepon</label>
                    <input type="text" name="phone" id="st_phone" class="form-control form-control-sm">
                </div>
                <div>
                    <label class="form-label small fw-semibold mb-1">Role Sistem *</label>
                    <select name="role_id" id="st_role" class="form-select form-select-sm" required>
                        <?php foreach ($roles as $r): ?>
                            <option value="<?= (int) $r['id'] ?>"><?= esc($r['display_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="form-label small fw-semibold mb-1">Password <span class="text-muted fw-normal" id="st_pw_hint">(Wajib untuk akun baru)</span></label>
                    <input type="password" name="password" id="st_pw" minlength="8" class="form-control form-control-sm" placeholder="Min. 8 karakter">
                </div>
                <div class="form-check form-switch mt-1">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="st_active" checked>
                    <label class="form-check-label small fw-semibold" for="st_active">Akun Aktif</label>
                </div>
                <button type="submit" class="btn btn-adm-gold btn-sm py-2 mt-1">
                    <i class="bi bi-check2-circle me-1"></i>Simpan Akun Staf
                </button>
            </form>
        </div>
    </div>

    <!-- Staff Accounts Table (Read, Edit & Delete) -->
    <div class="col-lg-8">
        <div class="adm-card p-3 h-100">
            <h2 class="h6 font-serif fw-bold mb-3">Daftar Akun Administrator & Staf Operasional</h2>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead>
                        <tr><th>Nama & Telepon</th><th>Email</th><th>Role</th><th>Login Terakhir</th><th>Status</th><th class="text-end">Aksi CRUD</th></tr>
                    </thead>
                    <tbody>
                        <?php $myId = (int) (current_user()['id'] ?? 0); ?>
                        <?php foreach ($staffList as $s): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?= esc($s['full_name']) ?></div>
                                    <div class="text-muted" style="font-size:0.73rem;"><?= esc($s['phone'] ?: '—') ?></div>
                                </td>
                                <td><?= esc($s['email']) ?></td>
                                <td><span class="badge bg-dark"><?= esc($s['role_display_name']) ?></span></td>
                                <td class="text-muted"><?= esc($s['last_login_at'] ?: '-') ?></td>
                                <td><?= (int) $s['is_active'] === 1 ? '<span class="badge bg-success-subtle text-success border">Aktif</span>' : '<span class="badge bg-danger-subtle text-danger border">Nonaktif</span>' ?></td>
                                <td class="text-end text-nowrap">
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-dark js-edit-staff" data-item="<?= esc(json_encode($s), 'attr') ?>">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </button>
                                        <?php if ((int) $s['id'] !== $myId): ?>
                                            <button type="button" class="btn btn-outline-danger js-del-staff"
                                                    data-id="<?= (int) $s['id'] ?>"
                                                    data-name="<?= esc($s['full_name']) ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<form action="" method="post" id="delStaffForm" class="d-none">
    <?= csrf_field() ?>
</form>

<!-- Role & Permission Matrix -->
<div class="adm-card p-4">
    <h2 class="h6 font-serif fw-bold mb-3 pb-2 border-bottom">Matriks Hak Akses Role & Permission (RBAC)</h2>
    <form action="<?= base_url('admin/staff/permissions') ?>" method="post">
        <?= csrf_field() ?>
        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle small">
                <thead>
                    <tr>
                        <th>Permission / Modul</th>
                        <?php foreach ($roles as $r): ?>
                            <?php if ($r['name'] === 'super_admin') continue; ?>
                            <th class="text-center"><?= esc($r['display_name']) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($permissions as $perm): ?>
                        <tr>
                            <td>
                                <strong><?= esc($perm['name']) ?></strong>
                                <span class="text-muted ms-1">(<?= esc($perm['description']) ?>)</span>
                            </td>
                            <?php foreach ($roles as $r): ?>
                                <?php if ($r['name'] === 'super_admin') continue; ?>
                                <?php $checked = in_array((int) $perm['id'], $roleMap[(int) $r['id']] ?? [], true); ?>
                                <td class="text-center">
                                    <input type="checkbox" class="form-check-input" name="perm[<?= (int) $r['id'] ?>][]" value="<?= (int) $perm['id'] ?>" <?= $checked ? 'checked' : '' ?>>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <button type="submit" class="btn btn-adm-primary btn-sm px-4">Simpan Matriks Permission</button>
    </form>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
document.querySelectorAll('.js-edit-staff').forEach(btn => {
    btn.addEventListener('click', () => {
        const s = JSON.parse(btn.dataset.item);
        document.getElementById('st_form_title').textContent = 'Edit Akun Staf: ' + s.full_name;
        document.getElementById('st_pw_hint').textContent = '(Kosongkan jika tidak diganti)';
        document.getElementById('st_id').value = s.id;
        document.getElementById('st_name').value = s.full_name;
        document.getElementById('st_email').value = s.email;
        document.getElementById('st_phone').value = s.phone || '';
        document.getElementById('st_role').value = s.role_id;
        document.getElementById('st_active').checked = parseInt(s.is_active, 10) === 1;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
});

function resetStaffForm() {
    document.getElementById('st_form_title').textContent = 'Tambah Akun Admin / Staf';
    document.getElementById('st_pw_hint').textContent = '(Wajib untuk akun baru)';
    document.getElementById('st_id').value = 0;
    document.getElementById('st_name').value = '';
    document.getElementById('st_email').value = '';
    document.getElementById('st_phone').value = '';
    document.getElementById('st_pw').value = '';
    document.getElementById('st_active').checked = true;
}

document.querySelectorAll('.js-del-staff').forEach(btn => {
    btn.addEventListener('click', function () {
        const id = this.getAttribute('data-id');
        const name = this.getAttribute('data-name');
        Swal.fire({
            icon: 'warning',
            title: 'Hapus Akun Staf?',
            text: 'Hapus akun staf "' + name + '" secara permanen?',
            showCancelButton: true,
            confirmButtonColor: '#B42318',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then(res => {
            if (res.isConfirmed) {
                const f = document.getElementById('delStaffForm');
                f.action = '<?= rtrim(base_url(), '/') ?>/admin/staff/delete/' + id;
                f.submit();
            }
        });
    });
});
</script>
<?= $this->endSection() ?>
