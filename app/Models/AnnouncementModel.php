<?php

namespace App\Models;

use CodeIgniter\Model;

class AnnouncementModel extends Model
{
    protected $table          = 'announcements';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'message', 'link_url', 'bg_color', 'text_color',
        'start_date', 'end_date', 'sort_order', 'is_active',
    ];

    public function getActiveScheduled(): array
    {
        $now  = time();
        $rows = $this->where('is_active', 1)->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->findAll();
        $out  = [];
        foreach ($rows as $r) {
            if (! empty($r['start_date']) && strtotime($r['start_date']) > $now) {
                continue;
            }
            if (! empty($r['end_date']) && strtotime($r['end_date']) < $now) {
                continue;
            }
            $out[] = $r;
        }
        return $out;
    }
}
