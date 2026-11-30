<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AuditLogModel;
use App\Models\PermissionModel;
use App\Models\RoleModel;
use App\Models\UserModel;
use App\Services\AuditService;

class SuperAdminController extends BaseController
{
    public function staff()
    {
        $db = db_connect();

        $staffList = $db->table('users u')
            ->select('u.*, r.name as role_name, r.display_name as role_display_name')
            ->join('roles r', 'r.id = u.role_id')
            ->where('r.name !=', 'customer')
            ->orderBy('u.role_id', 'ASC')
            ->get()
            ->getResultArray();

        $roles       = (new RoleModel())->where('name !=', 'customer')->findAll();
        $permissions = (new PermissionModel())->orderBy('group_name', 'ASC')->findAll();

        $rpRows  = $db->table('role_permissions')->get()->getResultArray();
        $roleMap = [];
        foreach ($rpRows as $rp) {
            $roleMap[(int) $rp['role_id']][] = (int) $rp['permission_id'];
        }

        return view('admin/staff_rbac', [
            'pageTitle'   => 'Manajemen Akun Admin & Role Permission (Super Admin)',
            'adminNav'    => 'staff',
            'staffList'   => $staffList,
            'roles'       => $roles,
            'permissions' => $permissions,
            'roleMap'     => $roleMap,
        ]);
    }

    public function saveStaff()
    {
        $userModel = new UserModel();
        $id        = (int) $this->request->getPost('id');
        $email     = strtolower(trim((string) $this->request->getPost('email')));
        $fullName  = trim((string) $this->request->getPost('full_name'));
        $roleId    = (int) $this->request->getPost('role_id');
        $password  = (string) $this->request->getPost('password');

        if ($email === '' || $fullName === '' || $roleId <= 0) {
            return redirect()->back()->with('error', 'Nama lengkap, email, dan role wajib diisi.');
        }

        $dup = $userModel->where('email', $email);
        if ($id > 0) {
            $dup->where('id !=', $id);
        }
        if ($dup->first()) {
            return redirect()->back()->with('error', 'Email sudah terdaftar.');
        }

        $payload = [
            'role_id'   => $roleId,
            'full_name' => $fullName,
            'email'     => $email,
            'phone'     => trim((string) $this->request->getPost('phone')),
            'is_active' => $this->request->getPost('is_active') === '1' ? 1 : 0,
        ];

        // Prevent super admin from deactivating own account
        if ($id > 0 && $id === (int) current_user()['id']) {
            $payload['is_active'] = 1;
        }

        if ($password !== '') {
            if (strlen($password) < 8) {
                return redirect()->back()->with('error', 'Password minimal 8 karakter.');
            }
            $payload['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        } elseif ($id === 0) {
            return redirect()->back()->with('error', 'Password wajib diisi untuk akun staf baru.');
        }

        if ($id > 0) {
            $userModel->update($id, $payload);
            AuditService::log('update_staff', 'rbac', 'Update akun staf: ' . $email, 'user', $id);
        } else {
            $payload['email_verified_at'] = date('Y-m-d H:i:s');
            $newId = $userModel->insert($payload);
            AuditService::log('create_staff', 'rbac', 'Tambah akun staf baru: ' . $email, 'user', $newId);
        }

        return redirect()->to(base_url('admin/staff'))->with('success', 'Data akun staf/administrator berhasil disimpan.');
    }

    public function deleteStaff(int $id)
    {
        $myId = (int) (current_user()['id'] ?? 0);
        if ($id === $myId) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun Super Administrator yang sedang Anda gunakan.');
        }

        $userModel = new UserModel();
        $staff     = $userModel->findWithRole($id);
        if (! $staff || ($staff['role_name'] ?? '') === 'customer') {
            return redirect()->back()->with('error', 'Akun staf tidak ditemukan.');
        }

        $userModel->delete($id);
        AuditService::log('delete_staff', 'rbac', 'Menghapus akun staf: ' . $staff['email'], 'user', $id);

        return redirect()->to(base_url('admin/staff'))->with('success', 'Akun staf "' . $staff['full_name'] . '" berhasil dihapus.');
    }

    public function updateRolePermissions()
    {
        $matrix = (array) ($this->request->getPost('perm') ?? []);
        $roles  = (new RoleModel())->where('name !=', 'customer')->where('name !=', 'super_admin')->findAll();
        $db     = db_connect();

        $db->transStart();
        foreach ($roles as $r) {
            $rid = (int) $r['id'];
            $db->table('role_permissions')->where('role_id', $rid)->delete();
            $selected = array_map('intval', (array) ($matrix[$rid] ?? []));
            foreach ($selected as $pid) {
                if ($pid > 0) {
                    $db->table('role_permissions')->insert(['role_id' => $rid, 'permission_id' => $pid]);
                }
            }
        }
        $db->transComplete();

        AuditService::log('update_role_permissions', 'rbac', 'Memperbarui matriks hak akses role staf');
        return redirect()->to(base_url('admin/staff'))->with('success', 'Hak akses (Role & Permission) berhasil diperbarui.');
    }

    public function system()
    {
        $module = trim((string) $this->request->getGet('module'));
        $model  = new AuditLogModel();
        if ($module !== '') {
            $model->where('module', $module);
        }
        $logs = $model->orderBy('id', 'DESC')->paginate(25, 'audit');

        return view('admin/system_audit', [
            'pageTitle' => 'Audit Log Aktivitas & Backup Database',
            'adminNav'  => 'system',
            'logs'      => $logs,
            'pager'     => $model->pager,
            'module'    => $module,
        ]);
    }

    /**
     * Generates a clean, downloadable SQL backup of the entire MySQL database (PRD 4.3 & 6.5).
     */
    public function downloadBackup()
    {
        $db     = db_connect();
        $tables = $db->listTables();

        $sql  = "-- ==========================================================\n";
        $sql .= "-- LUXURY PERFUME E-COMMERCE DATABASE BACKUP\n";
        $sql .= "-- Generated at: " . date('Y-m-d H:i:s') . " Asia/Jakarta\n";
        $sql .= "-- ==========================================================\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $table) {
            $createRow = $db->query("SHOW CREATE TABLE `{$table}`")->getRowArray();
            $createSql = $createRow['Create Table'] ?? '';
            $sql .= "DROP TABLE IF EXISTS `{$table}`;\n";
            $sql .= $createSql . ";\n\n";

            $rows = $db->table($table)->get()->getResultArray();
            if (! empty($rows)) {
                foreach ($rows as $row) {
                    $cols = array_map(static fn ($c) => "`{$c}`", array_keys($row));
                    $vals = array_map(static function ($v) use ($db) {
                        if ($v === null) {
                            return 'NULL';
                        }
                        return $db->escape($v);
                    }, array_values($row));
                    $sql .= "INSERT INTO `{$table}` (" . implode(', ', $cols) . ") VALUES (" . implode(', ', $vals) . ");\n";
                }
                $sql .= "\n";
            }
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        AuditService::log('download_backup', 'system', 'Super Admin mengunduh backup database SQL');

        $filename = 'backup_luxury_perfume_' . date('Ymd_His') . '.sql';
        return $this->response
            ->setHeader('Content-Type', 'application/sql')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($sql);
    }
}
