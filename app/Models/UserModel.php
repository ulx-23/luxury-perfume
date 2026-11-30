<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'role_id', 'full_name', 'email', 'phone', 'password_hash', 'avatar',
        'email_verified_at', 'verification_token', 'reset_token', 'reset_expires_at',
        'is_active', 'last_login_at',
    ];

    public function findWithRole(int $id): ?array
    {
        return $this->select('users.*, roles.name as role_name, roles.display_name as role_display_name')
            ->join('roles', 'roles.id = users.role_id')
            ->where('users.id', $id)
            ->first();
    }

    public function findByEmailWithRole(string $email): ?array
    {
        return $this->select('users.*, roles.name as role_name, roles.display_name as role_display_name')
            ->join('roles', 'roles.id = users.role_id')
            ->where('users.email', strtolower(trim($email)))
            ->first();
    }
}
