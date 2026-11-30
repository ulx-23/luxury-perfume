<?php

namespace App\Models;

use CodeIgniter\Model;

class LandingPageModel extends Model
{
    protected $table          = 'landing_pages';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'name', 'slug', 'status', 'published_version',
        'has_unpublished_changes', 'draft_sections_json',
        'published_by', 'published_at',
    ];

    public function findBySlug(string $slug = 'home'): ?array
    {
        return $this->where('slug', $slug)->first();
    }
}
