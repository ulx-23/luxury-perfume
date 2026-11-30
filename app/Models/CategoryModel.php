<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table         = 'categories';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'parent_id', 'name', 'slug', 'description', 'image',
        'discount_percent', 'sort_order', 'is_active',
    ];
}
