<?php

namespace App\Models;

use CodeIgniter\Model;

class WebsiteThemeModel extends Model
{
    protected $table          = 'website_themes';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'theme_name', 'theme_slug', 'configuration_json',
        'draft_configuration_json', 'is_active', 'updated_by',
    ];

    public function getActiveTheme(): ?array
    {
        return $this->where('is_active', 1)->orderBy('id', 'ASC')->first();
    }
}
