<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerAddressModel extends Model
{
    protected $table         = 'customer_addresses';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'user_id', 'label', 'recipient_name', 'phone', 'province', 'city',
        'district', 'subdistrict', 'postal_code', 'full_address', 'notes', 'is_default',
    ];
}
