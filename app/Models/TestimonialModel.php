<?php

namespace App\Models;

use CodeIgniter\Model;

class TestimonialModel extends Model
{
    protected $table         = 'testimonials';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'customer_name', 'customer_title', 'avatar', 'product_name',
        'rating', 'quote', 'sort_order', 'is_active',
    ];
}
