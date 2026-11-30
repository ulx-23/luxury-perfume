<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table         = 'order_items';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'order_id', 'product_id', 'product_variant_id', 'product_name',
        'brand_name', 'variant_name', 'sku', 'volume_ml', 'weight_grams',
        'original_price', 'unit_price', 'quantity', 'subtotal',
        'product_image', 'is_reviewed',
    ];
}
