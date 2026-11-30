<?php

namespace App\Models;

use CodeIgniter\Model;

class ShipmentModel extends Model
{
    protected $table         = 'shipments';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'order_id', 'courier_name', 'service_name', 'tracking_number',
        'shipping_cost', 'weight_total_grams', 'status', 'shipped_at',
        'delivered_at', 'received_by', 'shipping_notes', 'updated_by',
    ];
}
