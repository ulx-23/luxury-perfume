<?php

namespace App\Models;

use CodeIgniter\Model;

class BannerModel extends Model
{
    protected $table         = 'banners';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'title', 'subtitle', 'badge_text', 'description', 'image_path',
        'button_text', 'button_url', 'secondary_button_text', 'secondary_button_url',
        'position', 'sort_order', 'start_date', 'end_date', 'is_active',
    ];

    public function getActiveByPosition(string $position): array
    {
        $now = date('Y-m-d H:i:s');
        return $this->where('position', $position)
            ->where('is_active', 1)
            ->groupStart()
                ->where('start_date IS NULL', null, false)
                ->orWhere('start_date <=', $now)
            ->groupEnd()
            ->groupStart()
                ->where('end_date IS NULL', null, false)
                ->orWhere('end_date >=', $now)
            ->groupEnd()
            ->orderBy('sort_order', 'ASC')
            ->findAll();
    }
}
