<?php

namespace App\Services;

use App\Models\NavigationMenuModel;
use App\Models\WebsiteSettingModel;

class SettingService
{
    private const CACHE_KEY       = 'lp_website_settings_v2';
    private const CACHE_MENUS_KEY = 'lp_navigation_menus_v2';

    private static ?array $cache = null;

    public function getAll(bool $decryptSecrets = false): array
    {
        if (self::$cache === null) {
            $cached = cache(self::CACHE_KEY);
            if (is_array($cached) && ! empty($cached)) {
                self::$cache = $cached;
            } else {
                $model = new WebsiteSettingModel();
                $rows  = $model->findAll();
                $map   = [];
                foreach ($rows as $r) {
                    $map[$r['setting_key']] = [
                        'value' => $r['setting_value'],
                        'type'  => $r['setting_type'],
                        'group' => $r['setting_group'],
                    ];
                }
                self::$cache = $map;
                cache()->save(self::CACHE_KEY, $map, 3600);
            }
        }

        $result = [];
        foreach (self::$cache as $key => $meta) {
            $val = (string) ($meta['value'] ?? '');
            if ($meta['type'] === 'secret' && $val !== '') {
                $plain        = $this->decryptValue($val);
                $result[$key] = $decryptSecrets ? $plain : mask_secret($plain);
            } else {
                $result[$key] = $val;
            }
        }

        return $result;
    }

    public function get(string $key, mixed $default = '', bool $decryptSecret = false): mixed
    {
        $all = $this->getAll($decryptSecret);
        return array_key_exists($key, $all) && $all[$key] !== '' ? $all[$key] : $default;
    }

    public function getSecret(string $key, string $envFallbackKey = ''): string
    {
        $all = $this->getAll(true);
        $val = trim((string) ($all[$key] ?? ''));
        if ($val !== '') {
            return $val;
        }
        if ($envFallbackKey !== '') {
            return trim((string) env($envFallbackKey, ''));
        }
        return '';
    }

    public function setMany(array $keyValues, string $group = 'general', ?int $updatedBy = null): void
    {
        $model = new WebsiteSettingModel();

        foreach ($keyValues as $key => $rawValue) {
            $existing = $model->where('setting_key', $key)->first();
            $type     = $existing['setting_type'] ?? 'text';

            if ($type === 'secret') {
                $trimmed = trim((string) $rawValue);
                if ($trimmed === '' || str_contains($trimmed, '•')) {
                    continue;
                }
                $rawValue = $this->encryptValue($trimmed);
            }

            if ($existing) {
                $model->update($existing['id'], [
                    'setting_value' => (string) $rawValue,
                    'updated_by'    => $updatedBy,
                ]);
            } else {
                $model->insert([
                    'setting_group' => $group,
                    'setting_key'   => $key,
                    'setting_value' => (string) $rawValue,
                    'setting_type'  => $type,
                    'is_public'     => $type === 'secret' ? 0 : 1,
                    'updated_by'    => $updatedBy,
                ]);
            }
        }

        $this->invalidateCache();
    }

    public function clearSecret(string $key, ?int $updatedBy = null): void
    {
        $model    = new WebsiteSettingModel();
        $existing = $model->where('setting_key', $key)->first();
        if ($existing) {
            $model->update($existing['id'], ['setting_value' => '', 'updated_by' => $updatedBy]);
            $this->invalidateCache();
        }
    }

    public function invalidateCache(): void
    {
        self::$cache = null;
        cache()->delete(self::CACHE_KEY);
        cache()->delete(self::CACHE_MENUS_KEY);
    }

    public function getHomepageSections(): array
    {
        $raw  = $this->get('homepage_sections', '[]');
        $list = json_decode((string) $raw, true);
        if (! is_array($list) || empty($list)) {
            return [
                ['key' => 'brand_intro',  'label' => 'Discover Your Signature Scent', 'enabled' => true, 'limit' => 1],
                ['key' => 'categories',   'label' => 'Featured Collections',          'enabled' => true, 'limit' => 6],
                ['key' => 'featured',     'label' => 'Signature Collection',          'enabled' => true, 'limit' => 4],
                ['key' => 'bestsellers',  'label' => 'Best Sellers',                  'enabled' => true, 'limit' => 4],
                ['key' => 'newest',       'label' => 'New Arrivals',                  'enabled' => true, 'limit' => 4],
                ['key' => 'recommended',  'label' => 'Exclusive Selection',           'enabled' => true, 'limit' => 4],
                ['key' => 'discounted',   'label' => 'Special Offers',                'enabled' => true, 'limit' => 4],
                ['key' => 'brands',       'label' => 'Maison & Brand Partners',       'enabled' => true, 'limit' => 8],
                ['key' => 'testimonials', 'label' => 'Client Reflections',            'enabled' => true, 'limit' => 3],
                ['key' => 'newsletter',   'label' => 'The Private Journal',           'enabled' => true, 'limit' => 1],
            ];
        }
        return $list;
    }

    public function getMenusByLocation(): array
    {
        $cached = cache(self::CACHE_MENUS_KEY);
        if (is_array($cached)) {
            return $cached;
        }

        $menuModel = new NavigationMenuModel();
        $rows      = $menuModel->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll();
        $grouped   = ['header' => [], 'footer_shop' => [], 'footer_info' => []];
        foreach ($rows as $r) {
            $loc             = $r['location'] ?? 'header';
            $grouped[$loc][] = $r;
        }

        cache()->save(self::CACHE_MENUS_KEY, $grouped, 3600);
        return $grouped;
    }

    public function isAnnouncementActive(array $settings): bool
    {
        if (($settings['announcement_enabled'] ?? '1') !== '1') {
            return false;
        }
        if (trim((string) ($settings['announcement_bar'] ?? '')) === '') {
            return false;
        }
        $now   = time();
        $start = trim((string) ($settings['announcement_start_date'] ?? ''));
        $end   = trim((string) ($settings['announcement_end_date'] ?? ''));

        if ($start !== '' && strtotime($start) > $now) {
            return false;
        }
        if ($end !== '' && strtotime($end) < $now) {
            return false;
        }
        return true;
    }

    private function encryptValue(string $plain): string
    {
        try {
            $encrypter = service('encrypter');
            return 'ENC::' . base64_encode($encrypter->encrypt($plain));
        } catch (\Throwable $e) {
            return $plain;
        }
    }

    private function decryptValue(string $stored): string
    {
        if (! str_starts_with($stored, 'ENC::')) {
            return $stored;
        }
        try {
            $encrypter = service('encrypter');
            $cipher    = base64_decode(substr($stored, 5), true);
            if ($cipher === false) {
                return '';
            }
            return (string) $encrypter->decrypt($cipher);
        } catch (\Throwable $e) {
            return '';
        }
    }
}
