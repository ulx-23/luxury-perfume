<?php

namespace App\Models;

use CodeIgniter\Model;

class WebsiteSettingModel extends Model
{
    protected $table         = 'website_settings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'setting_group', 'setting_key', 'setting_value', 'setting_type', 'is_public', 'updated_by',
    ];
}
