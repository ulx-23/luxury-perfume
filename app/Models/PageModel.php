<?php

namespace App\Models;

use CodeIgniter\Model;

class PageModel extends Model
{
    protected $table         = 'pages';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'page_type', 'title', 'slug', 'excerpt', 'content', 'featured_image',
        'author_name', 'meta_title', 'meta_description', 'is_published', 'published_at',
    ];
}
