<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MediaLibraryModel;
use App\Services\AuditService;

class MediaLibraryController extends BaseController
{
    private const ALLOWED_EXT  = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
    private const ALLOWED_MIME = [
        'image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml',
    ];
    private const MAX_BYTES = 5242880; // 5 MB

    public function index()
    {
        $q      = trim((string) $this->request->getGet('q'));
        $type   = trim((string) $this->request->getGet('type'));
        $folder = trim((string) $this->request->getGet('folder'));

        $items = $this->queryMedia($q, $type, $folder, 120);

        return view('admin/website/media', [
            'pageTitle' => 'Media Library & Asset Manager',
            'adminNav'  => 'ws_media',
            'items'     => $items,
            'q'         => $q,
            'type'      => $type,
            'folder'    => $folder,
        ]);
    }

    /**
     * JSON API used by Media Library page & Reusable Media Picker Modal
     */
    public function listJson()
    {
        $q      = trim((string) $this->request->getGet('q'));
        $type   = trim((string) $this->request->getGet('type'));
        $folder = trim((string) $this->request->getGet('folder'));

        $items = $this->queryMedia($q, $type, $folder, 150);
        foreach ($items as &$it) {
            $it['url']        = media_url($it['file_path']);
            $it['size_human'] = $this->formatBytes((int) $it['file_size']);
        }
        unset($it);

        return $this->response->setJSON([
            'success' => true,
            'items'   => $items,
        ]);
    }

    private function queryMedia(string $q, string $type, string $folder, int $limit): array
    {
        $model = new MediaLibraryModel();

        if ($q !== '') {
            $model->groupStart()
                ->like('file_name', $q)
                ->orLike('original_name', $q)
                ->orLike('alt_text', $q)
                ->orLike('file_path', $q)
                ->groupEnd();
        }

        if ($type !== '') {
            if ($type === 'jpg') {
                $model->whereIn('file_ext', ['jpg', 'jpeg']);
            } else {
                $model->where('file_ext', $type);
            }
        }

        if ($folder !== '') {
            $model->where('folder', $folder);
        }

        return $model->orderBy('id', 'DESC')->findAll($limit);
    }

    /**
     * Single & Multiple Secure Image Upload with Automatic WebP Optimization
     */
    public function upload()
    {
        $isAjax = $this->request->isAJAX() || str_contains($this->request->getHeaderLine('Accept'), 'application/json');
        $userId = (int) (current_user()['id'] ?? 1);
        $folder = preg_replace('/[^a-z0-9_-]/', '', strtolower((string) ($this->request->getPost('folder') ?: 'media'))) ?: 'media';
        if (! in_array($folder, ['media', 'banners', 'products', 'categories', 'brands', 'logos'], true)) {
            $folder = 'media';
        }

        $convertWebp = $this->request->getPost('convert_webp') !== '0';

        $uploadedFiles = $this->request->getFileMultiple('files');
        if (empty($uploadedFiles)) {
            $single = $this->request->getFile('file');
            if ($single) {
                $uploadedFiles = [$single];
            }
        }

        if (empty($uploadedFiles)) {
            return $this->respondResult($isAjax, false, 'Pilih minimal satu file gambar untuk diunggah.', [], 422);
        }

        $targetDir = FCPATH . 'uploads/' . $folder;
        if (! is_dir($targetDir)) {
            @mkdir($targetDir, 0775, true);
        }

        $model   = new MediaLibraryModel();
        $saved   = [];
        $errors  = [];

        foreach ($uploadedFiles as $file) {
            if (! $file || ! $file->isValid() || $file->hasMoved()) {
                $errors[] = 'File tidak valid atau gagal diunggah.';
                continue;
            }

            if ($file->getSize() > self::MAX_BYTES) {
                $errors[] = $file->getClientName() . ' melebihi batas ukuran 5 MB.';
                continue;
            }

            $origName = $file->getClientName();
            $ext      = strtolower($file->getClientExtension() ?: $file->guessExtension() ?: '');
            if (! in_array($ext, self::ALLOWED_EXT, true)) {
                $errors[] = $origName . ': ekstensi tidak diizinkan (hanya JPG, PNG, WEBP, GIF, SVG).';
                continue;
            }

            $tmpPath  = $file->getTempName();
            $realMime = '';
            try {
                if (function_exists('mime_content_type')) {
                    $realMime = (string) @mime_content_type($tmpPath);
                }
                if ($realMime === '') {
                    $realMime = (string) $file->getMimeType();
                }
            } catch (\Throwable $e) {
                $realMime = 'application/octet-stream';
            }

            // Block disguised scripts / PHP / HTML payloads
            $headSample = (string) @file_get_contents($tmpPath, false, null, 0, 1024);
            if (preg_match('/<\?php|<script|onerror\s*=|onload\s*=/i', $headSample)) {
                $errors[] = $origName . ': terdeteksi konten skrip berbahaya dan ditolak.';
                continue;
            }

            if (! in_array($realMime, self::ALLOWED_MIME, true)) {
                $errors[] = $origName . ': tipe MIME (' . $realMime . ') tidak valid.';
                continue;
            }

            $width  = null;
            $height = null;
            if ($ext !== 'svg') {
                $imgInfo = @getimagesize($tmpPath);
                if (! is_array($imgInfo) || empty($imgInfo[0]) || empty($imgInfo[1])) {
                    $errors[] = $origName . ': bukan file gambar raster yang valid.';
                    continue;
                }
                $width    = (int) $imgInfo[0];
                $height   = (int) $imgInfo[1];
                $realMime = $imgInfo['mime'] ?? $realMime;
            }

            $safeStem = preg_replace('/[^a-z0-9\-_]/', '-', strtolower(pathinfo($origName, PATHINFO_FILENAME))) ?: 'asset';
            $safeStem = trim((string) preg_replace('/-+/', '-', $safeStem), '-') ?: 'asset';
            $unique   = substr(bin2hex(random_bytes(3)), 0, 6);
            $newName  = $safeStem . '-' . time() . '-' . $unique . '.' . $ext;

            $file->move($targetDir, $newName);
            $absSaved = $targetDir . '/' . $newName;
            $relPath  = 'uploads/' . $folder . '/' . $newName;
            $webpRel  = null;

            // Convert JPG/PNG to optimized WebP if supported & enabled
            if ($convertWebp && in_array($ext, ['jpg', 'jpeg', 'png'], true) && function_exists('imagewebp')) {
                $webpName = $safeStem . '-' . time() . '-' . $unique . '.webp';
                $absWebp  = $targetDir . '/' . $webpName;
                if ($this->generateWebp($absSaved, $absWebp, $ext)) {
                    @unlink($absSaved);
                    $newName  = $webpName;
                    $absSaved = $absWebp;
                    $relPath  = 'uploads/' . $folder . '/' . $webpName;
                    $webpRel  = $relPath;
                    $ext      = 'webp';
                    $realMime = 'image/webp';
                }
            } elseif ($ext === 'webp') {
                $webpRel = $relPath;
            }

            $altText = trim((string) ($this->request->getPost('alt_text') ?: ('L\'ESSENCE — ' . ucwords(str_replace('-', ' ', $safeStem)))));
            $finalSz = (int) @filesize($absSaved);

            $id = $model->insert([
                'file_name'     => $newName,
                'original_name' => $origName,
                'file_path'     => $relPath,
                'webp_path'     => $webpRel,
                'file_type'     => $realMime,
                'file_ext'      => $ext,
                'file_size'     => $finalSz,
                'width'         => $width,
                'height'        => $height,
                'alt_text'      => $altText,
                'folder'        => $folder,
                'uploaded_by'   => $userId,
            ]);

            $row               = $model->find((int) $id);
            $row['url']        = media_url($relPath);
            $row['size_human'] = $this->formatBytes($finalSz);
            $saved[]           = $row;
        }

        if (empty($saved)) {
            return $this->respondResult($isAjax, false, implode(' ', $errors) ?: 'Gagal mengunggah gambar.', [], 422);
        }

        AuditService::log('upload_media', 'website_cms', 'Mengunggah ' . count($saved) . ' aset gambar ke Media Library');

        $msg = count($saved) . ' gambar berhasil diunggah' . (! empty($errors) ? (' (' . implode('; ', $errors) . ')') : '.');
        return $this->respondResult($isAjax, true, $msg, ['items' => $saved, 'errors' => $errors]);
    }

    /**
     * Update Media Metadata (Rename safe file label / physical rename & Alt Text)
     */
    public function update(int $id)
    {
        $isAjax = $this->request->isAJAX() || str_contains($this->request->getHeaderLine('Accept'), 'application/json');
        $model  = new MediaLibraryModel();
        $row    = $model->find($id);

        if (! $row) {
            return $this->respondResult($isAjax, false, 'Aset media tidak ditemukan.', [], 404);
        }

        $altText = trim((string) $this->request->getPost('alt_text'));
        $rawName = trim((string) $this->request->getPost('file_name'));

        $payload = [
            'alt_text' => $altText,
        ];

        // Allow safe rename of file_name if changed and not currently locked by active references
        if ($rawName !== '' && $rawName !== $row['file_name']) {
            $ext      = $row['file_ext'] ?: pathinfo($row['file_path'], PATHINFO_EXTENSION);
            $cleanBase = preg_replace('/[^a-z0-9\-_]/', '-', strtolower(pathinfo($rawName, PATHINFO_FILENAME))) ?: '';
            $cleanBase = trim((string) preg_replace('/-+/', '-', $cleanBase), '-');

            if ($cleanBase !== '') {
                $targetFileName = $cleanBase . '.' . $ext;
                $targetRelPath  = 'uploads/' . $row['folder'] . '/' . $targetFileName;

                if ($targetRelPath !== $row['file_path']) {
                    $usages = $this->findActiveUsages($row['file_path']);
                    if (! empty($usages)) {
                        // Update display original_name & alt_text without breaking active URL references
                        $payload['original_name'] = $targetFileName;
                    } elseif (! is_file(FCPATH . $targetRelPath) && is_file(FCPATH . $row['file_path'])) {
                        if (@rename(FCPATH . $row['file_path'], FCPATH . $targetRelPath)) {
                            $payload['file_name'] = $targetFileName;
                            $payload['file_path'] = $targetRelPath;
                            if ($row['webp_path'] === $row['file_path']) {
                                $payload['webp_path'] = $targetRelPath;
                            }
                        }
                    }
                }
            }
        }

        $model->update($id, $payload);
        AuditService::log('update_media', 'website_cms', 'Memperbarui metadata media #' . $id, 'media', $id);

        $updated        = $model->find($id);
        $updated['url'] = media_url($updated['file_path']);

        return $this->respondResult($isAjax, true, 'Informasi media berhasil diperbarui.', ['item' => $updated]);
    }

    /**
     * Delete Media Asset — Blocks deletion if still referenced by active sections/entities!
     */
    public function delete(int $id)
    {
        $isAjax = $this->request->isAJAX() || str_contains($this->request->getHeaderLine('Accept'), 'application/json');
        $model  = new MediaLibraryModel();
        $row    = $model->find($id);

        if (! $row) {
            return $this->respondResult($isAjax, false, 'Aset media tidak ditemukan.', [], 404);
        }

        $usages = $this->findActiveUsages($row['file_path']);
        if (! empty($usages)) {
            $msg = 'Gambar tidak dapat dihapus karena masih digunakan oleh komponen aktif: ' . implode(', ', array_slice($usages, 0, 4)) . '.';
            return $this->respondResult($isAjax, false, $msg, ['usages' => $usages], 409);
        }

        $abs = FCPATH . ltrim($row['file_path'], '/');
        if (is_file($abs) && str_starts_with(realpath($abs) ?: '', realpath(FCPATH . 'uploads') ?: '')) {
            @unlink($abs);
        }

        $model->delete($id);
        AuditService::log('delete_media', 'website_cms', 'Menghapus media: ' . $row['file_path'], 'media', $id);

        return $this->respondResult($isAjax, true, 'Gambar berhasil dihapus dari Media Library.');
    }

    /**
     * Detect if a media path is actively referenced in published/draft landing sections, banners, products, popups, or settings.
     */
    public function findActiveUsages(string $relPath): array
    {
        $relPath = ltrim(trim($relPath), '/');
        if ($relPath === '') {
            return [];
        }

        $db     = db_connect();
        $usages = [];

        if ($db->tableExists('landing_page_sections')) {
            $secs = $db->table('landing_page_sections')
                ->select('section_name')
                ->where('is_active', 1)
                ->like('configuration_json', $relPath)
                ->get()
                ->getResultArray();
            foreach ($secs as $s) {
                $usages[] = 'Section "' . $s['section_name'] . '"';
            }
        }

        if ($db->tableExists('landing_pages')) {
            $drafts = $db->table('landing_pages')
                ->select('name')
                ->where('has_unpublished_changes', 1)
                ->like('draft_sections_json', $relPath)
                ->get()
                ->getResultArray();
            foreach ($drafts as $d) {
                $usages[] = 'Draft "' . $d['name'] . '"';
            }
        }

        $banners = $db->table('banners')
            ->select('title')
            ->where('is_active', 1)
            ->where('image_path', $relPath)
            ->get()
            ->getResultArray();
        foreach ($banners as $b) {
            $usages[] = 'Banner "' . $b['title'] . '"';
        }

        $prods = $db->table('products')
            ->select('name')
            ->where('is_active', 1)
            ->groupStart()
                ->where('main_image', $relPath)
                ->orWhere('hover_image', $relPath)
            ->groupEnd()
            ->get()
            ->getResultArray();
        foreach ($prods as $p) {
            $usages[] = 'Produk "' . $p['name'] . '"';
        }

        $settings = $db->table('website_settings')
            ->select('setting_key')
            ->where('setting_value', $relPath)
            ->get()
            ->getResultArray();
        foreach ($settings as $st) {
            $usages[] = 'Setting "' . $st['setting_key'] . '"';
        }

        if ($db->tableExists('promotional_popups')) {
            $popups = $db->table('promotional_popups')
                ->select('title')
                ->where('is_active', 1)
                ->where('image_path', $relPath)
                ->get()
                ->getResultArray();
            foreach ($popups as $pp) {
                $usages[] = 'Popup "' . $pp['title'] . '"';
            }
        }

        return array_values(array_unique($usages));
    }

    private function generateWebp(string $srcPath, string $destWebpPath, string $ext): bool
    {
        try {
            $im = null;
            if (in_array($ext, ['jpg', 'jpeg'], true) && function_exists('imagecreatefromjpeg')) {
                $im = @imagecreatefromjpeg($srcPath);
            } elseif ($ext === 'png' && function_exists('imagecreatefrompng')) {
                $im = @imagecreatefrompng($srcPath);
                if ($im) {
                    imagepalettetotruecolor($im);
                    imagealphablending($im, true);
                    imagesavealpha($im, true);
                }
            }
            if (! $im) {
                return false;
            }
            $ok = @imagewebp($im, $destWebpPath, 86);
            imagedestroy($im);
            return (bool) $ok && is_file($destWebpPath);
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    }

    private function respondResult(bool $isAjax, bool $success, string $message, array $extra = [], int $status = 200)
    {
        if ($isAjax) {
            return $this->response->setStatusCode($status)->setJSON(array_merge([
                'success'   => $success,
                'message'   => $message,
                'csrf_hash' => csrf_hash(),
            ], $extra));
        }

        if ($success) {
            return redirect()->back()->with('success', $message);
        }
        return redirect()->back()->with('error', $message);
    }
}
