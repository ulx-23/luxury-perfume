<?php

namespace App\Models;

use CodeIgniter\Model;

class PromotionalPopupModel extends Model
{
    protected $table          = 'promotional_popups';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'title', 'subtitle', 'description', 'popup_type',
        'image_path', 'cta_text', 'cta_url', 'coupon_code',
        'bg_color', 'text_color', 'delay_seconds', 'frequency',
        'target_audience', 'show_desktop', 'show_mobile',
        'start_date', 'end_date', 'is_active',
    ];

    public function getActiveForVisitor(bool $isLoggedIn): ?array
    {
        $now  = time();
        $rows = $this->where('is_active', 1)->orderBy('id', 'DESC')->findAll();
        foreach ($rows as $r) {
            if (! empty($r['start_date']) && strtotime($r['start_date']) > $now) {
                continue;
            }
            if (! empty($r['end_date']) && strtotime($r['end_date']) < $now) {
                continue;
            }
            $aud = $r['target_audience'] ?? 'all';
            if ($aud === 'guest' && $isLoggedIn) {
                continue;
            }
            if ($aud === 'logged_in' && ! $isLoggedIn) {
                continue;
            }
            return $r;
        }
        return null;
    }
}
