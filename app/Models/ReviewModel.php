<?php

namespace App\Models;

use CodeIgniter\Model;

class ReviewModel extends Model
{
    protected $table         = 'reviews';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'user_id', 'product_id', 'order_id', 'order_item_id', 'rating',
        'title', 'review_text', 'photo_path', 'status', 'is_reported',
        'report_reason', 'admin_reply',
    ];
}
