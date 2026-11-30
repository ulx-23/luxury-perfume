<?php

namespace App\Models;

use CodeIgniter\Model;

class InventoryMovementModel extends Model
{
    protected $table         = 'inventory_movements';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'product_id', 'product_variant_id', 'order_id', 'movement_type',
        'quantity', 'stock_before', 'stock_after', 'reference_code',
        'notes', 'created_by', 'created_at',
    ];
}
