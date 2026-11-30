<?php

namespace App\Models;

use CodeIgniter\Model;

class NavigationMenuModel extends Model
{
    protected $table         = 'navigation_menus';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'parent_id', 'location', 'title', 'url', 'target', 'icon', 'sort_order', 'is_active',
    ];
}
