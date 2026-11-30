<?php

namespace App\Models;

use CodeIgniter\Model;

class UserOtpModel extends Model
{
    protected $table         = 'user_otps';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'user_id', 'email', 'purpose', 'otp_hash',
        'attempts', 'expires_at', 'verified_at',
        'ip_address', 'created_at',
    ];
}
