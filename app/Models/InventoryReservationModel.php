<?php

namespace App\Models;

use CodeIgniter\Model;

class InventoryReservationModel extends Model
{
    protected $table         = 'inventory_reservations';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'order_id', 'product_id', 'product_variant_id', 'quantity',
        'status', 'expires_at', 'released_at', 'committed_at',
    ];
}
