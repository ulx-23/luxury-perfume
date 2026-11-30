<?php

namespace App\Models;

use CodeIgniter\Model;

class LandingPageSectionModel extends Model
{
    protected $table          = 'landing_page_sections';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'landing_page_id', 'section_type', 'section_name',
        'section_key', 'configuration_json', 'sort_order', 'is_active',
    ];

    public function getForPage(int $landingPageId, bool $activeOnly = false): array
    {
        $builder = $this->where('landing_page_id', $landingPageId);
        if ($activeOnly) {
            $builder->where('is_active', 1);
        }
        $rows = $builder->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->findAll();
        foreach ($rows as &$r) {
            $cfg         = json_decode((string) ($r['configuration_json'] ?? '{}'), true);
            $r['config'] = is_array($cfg) ? $cfg : [];
        }
        unset($r);
        return $rows;
    }
}
