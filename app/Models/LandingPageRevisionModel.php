<?php

namespace App\Models;

use CodeIgniter\Model;

class LandingPageRevisionModel extends Model
{
    protected $table         = 'landing_page_revisions';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'landing_page_id', 'version_number', 'action_type',
        'summary', 'revision_data', 'created_by', 'created_at',
    ];

    public function getHistoryWithAuthor(int $landingPageId, int $limit = 25): array
    {
        return $this->select('landing_page_revisions.*, users.full_name as author_name, users.email as author_email')
            ->join('users', 'users.id = landing_page_revisions.created_by', 'left')
            ->where('landing_page_revisions.landing_page_id', $landingPageId)
            ->orderBy('landing_page_revisions.version_number', 'DESC')
            ->orderBy('landing_page_revisions.id', 'DESC')
            ->findAll($limit);
    }
}
