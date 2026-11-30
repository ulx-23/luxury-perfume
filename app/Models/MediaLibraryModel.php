<?php

namespace App\Models;

use CodeIgniter\Model;

class MediaLibraryModel extends Model
{
    protected $table          = 'media_library';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'file_name', 'original_name', 'file_path', 'webp_path',
        'file_type', 'file_ext', 'file_size', 'width', 'height',
        'alt_text', 'folder', 'uploaded_by',
    ];
}
