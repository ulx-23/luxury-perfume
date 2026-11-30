<?php

namespace App\Services;

use App\Models\WebsiteThemeModel;

class ThemeService
{
    private const CACHE_KEY = 'lp_active_website_theme_v1';

    private const ALLOWED_FONTS = [
        'Cormorant Garamond',
        'Playfair Display',
        'Cinzel',
        'Libre Baskerville',
        'Inter',
        'Manrope',
        'Plus Jakarta Sans',
        'Montserrat',
    ];

    public function getAllowedFonts(): array
    {
        return self::ALLOWED_FONTS;
    }

    public function getDefaults(): array
    {
        return [
            // 5.1 Color Management
            'primary_color'          => '#151515',
            'secondary_color'        => '#F8F6F2',
            'accent_color'           => '#C6A36B',
            'background_color'       => '#F8F6F2',
            'surface_color'          => '#FFFFFF',
            'warm_beige'             => '#E9E1D5',
            'heading_color'          => '#151515',
            'body_text_color'        => '#2B2927',
            'muted_text_color'       => '#77736E',
            'border_color'           => '#E7E2DA',
            'button_color'           => '#151515',
            'button_text_color'      => '#FFFFFF',
            'button_hover_color'     => '#38291F',

            // 5.2 Typography Settings
            'heading_font'           => 'Cormorant Garamond',
            'body_font'              => 'Inter',
            'nav_font'               => 'Inter',
            'button_font'            => 'Inter',
            'heading_scale'          => 100, // percentage 85 - 125
            'body_size'              => 15,  // px 13 - 18
            'heading_weight'         => '600',
            'body_weight'            => '400',
            'line_height'            => '1.65',
            'heading_letter_spacing' => '0.01em',
            'eyebrow_letter_spacing' => '0.18em',

            // 5.3 Layout Settings
            'container_max_width'    => 1340, // px 1140 - 1600
            'section_spacing'        => 72,   // px 36 - 120
            'section_spacing_mobile' => 44,   // px 24 - 80
            'content_spacing'        => 24,   // px 12 - 48
            'border_radius'          => 4,    // px 0 - 20
            'button_radius'          => 2,    // px 0 - 30
            'card_radius'            => 4,    // px 0 - 20
            'grid_gap'               => 24,   // px 12 - 40
            'header_height'          => 78,   // px 60 - 110
            'footer_spacing'         => 64,   // px 36 - 110

            // 5.4 Button Settings
            'button_style'           => 'solid', // solid | outline | text_link | minimal_luxury
            'button_padding_y'       => 11,      // px 8 - 18
            'button_padding_x'       => 26,      // px 16 - 42
            'button_font_weight'     => '600',
            'button_uppercase'       => 1,
        ];
    }

    public function getPublishedTheme(bool $includeDraft = false): array
    {
        $defaults = $this->getDefaults();

        if (! $includeDraft) {
            $cached = cache(self::CACHE_KEY);
            if (is_array($cached) && ! empty($cached)) {
                return array_merge($defaults, $cached);
            }
        }

        try {
            $model = new WebsiteThemeModel();
            $row   = $model->getActiveTheme();
            if (! $row) {
                return $defaults;
            }

            $json = ($includeDraft && ! empty($row['draft_configuration_json']))
                ? $row['draft_configuration_json']
                : $row['configuration_json'];

            $parsed = json_decode((string) $json, true);
            $merged = array_merge($defaults, is_array($parsed) ? $parsed : []);

            if (! $includeDraft) {
                cache()->save(self::CACHE_KEY, $merged, 3600);
            }

            return $merged;
        } catch (\Throwable $e) {
            return $defaults;
        }
    }

    public function normalizeThemeConfig(array $input): array
    {
        $d   = $this->getDefaults();
        $out = $d;

        $colorKeys = [
            'primary_color', 'secondary_color', 'accent_color', 'background_color',
            'surface_color', 'warm_beige', 'heading_color', 'body_text_color',
            'muted_text_color', 'border_color', 'button_color', 'button_text_color', 'button_hover_color',
        ];
        foreach ($colorKeys as $ck) {
            if (isset($input[$ck])) {
                $out[$ck] = HtmlSanitizerService::sanitizeColor((string) $input[$ck], $d[$ck]);
            }
        }

        foreach (['heading_font', 'body_font', 'nav_font', 'button_font'] as $fk) {
            if (! empty($input[$fk]) && in_array($input[$fk], self::ALLOWED_FONTS, true)) {
                $out[$fk] = $input[$fk];
            }
        }

        $intBounds = [
            'heading_scale'          => [85, 125],
            'body_size'              => [13, 18],
            'container_max_width'    => [1140, 1600],
            'section_spacing'        => [32, 130],
            'section_spacing_mobile' => [20, 84],
            'content_spacing'        => [12, 48],
            'border_radius'          => [0, 24],
            'button_radius'          => [0, 32],
            'card_radius'            => [0, 24],
            'grid_gap'               => [12, 40],
            'header_height'          => [60, 115],
            'footer_spacing'         => [32, 110],
            'button_padding_y'       => [7, 18],
            'button_padding_x'       => [14, 44],
        ];
        foreach ($intBounds as $ik => [$min, $max]) {
            if (isset($input[$ik]) && $input[$ik] !== '') {
                $out[$ik] = max($min, min($max, (int) $input[$ik]));
            }
        }

        foreach (['heading_weight', 'body_weight', 'button_font_weight'] as $wk) {
            if (! empty($input[$wk]) && in_array((string) $input[$wk], ['300', '400', '500', '600', '700'], true)) {
                $out[$wk] = (string) $input[$wk];
            }
        }

        if (! empty($input['line_height'])) {
            $lh = max(1.3, min(2.1, (float) $input['line_height']));
            $out['line_height'] = number_format($lh, 2, '.', '');
        }

        foreach (['heading_letter_spacing', 'eyebrow_letter_spacing'] as $lsk) {
            if (isset($input[$lsk]) && preg_match('/^-?[0-9.]+(em|px)$/', trim((string) $input[$lsk]))) {
                $out[$lsk] = trim((string) $input[$lsk]);
            }
        }

        if (! empty($input['button_style']) && in_array($input['button_style'], ['solid', 'outline', 'text_link', 'minimal_luxury'], true)) {
            $out['button_style'] = $input['button_style'];
        }

        $out['button_uppercase'] = ! empty($input['button_uppercase']) ? 1 : 0;

        return $out;
    }

    public function saveTheme(array $input, int $userId, bool $asDraftOnly = false): array
    {
        $normalized = $this->normalizeThemeConfig($input);
        $json       = json_encode($normalized, JSON_UNESCAPED_UNICODE);

        $model = new WebsiteThemeModel();
        $row   = $model->getActiveTheme();

        if (! $row) {
            $model->insert([
                'theme_name'               => 'L\'ESSENCE Signature Haute Parfumerie',
                'theme_slug'               => 'lessence-signature',
                'configuration_json'       => $json,
                'draft_configuration_json' => $asDraftOnly ? $json : null,
                'is_active'                => 1,
                'updated_by'               => $userId,
            ]);
        } else {
            $payload = ['updated_by' => $userId];
            if ($asDraftOnly) {
                $payload['draft_configuration_json'] = $json;
            } else {
                $payload['configuration_json']       = $json;
                $payload['draft_configuration_json'] = null;
            }
            $model->update((int) $row['id'], $payload);
        }

        if (! $asDraftOnly) {
            // Keep core website_settings synchronized so legacy screens stay cohesive
            (new SettingService())->setMany([
                'primary_color'   => $normalized['primary_color'],
                'secondary_color' => $normalized['secondary_color'],
                'accent_color'    => $normalized['accent_color'],
                'font_heading'    => $normalized['heading_font'],
                'font_body'       => $normalized['body_font'],
            ], 'appearance', $userId);
            $this->invalidateCache();
        }

        return $normalized;
    }

    public function invalidateCache(): void
    {
        cache()->delete(self::CACHE_KEY);
    }

    public function compileCssVariables(array $theme): string
    {
        $t = array_merge($this->getDefaults(), $theme);

        $btnBg     = $t['button_color'];
        $btnText   = $t['button_text_color'];
        $btnBorder = $t['button_color'];
        if ($t['button_style'] === 'outline') {
            $btnBg   = 'transparent';
            $btnText = $t['button_color'];
        } elseif ($t['button_style'] === 'minimal_luxury') {
            $btnBg     = $t['primary_color'];
            $btnBorder = $t['accent_color'];
        } elseif ($t['button_style'] === 'text_link') {
            $btnBg     = 'transparent';
            $btnText   = $t['primary_color'];
            $btnBorder = 'transparent';
        }

        $scaleFactor = round(((int) $t['heading_scale']) / 100, 3);
        $btnTransform = ! empty($t['button_uppercase']) ? 'uppercase' : 'none';

        return <<<CSS
:root {
    --lp-primary: {$t['primary_color']};
    --lp-secondary: {$t['secondary_color']};
    --lp-accent: {$t['accent_color']};
    --lp-bg: {$t['background_color']};
    --lp-surface: {$t['surface_color']};
    --lp-warm-beige: {$t['warm_beige']};
    --lp-heading-color: {$t['heading_color']};
    --lp-body-color: {$t['body_text_color']};
    --lp-muted: {$t['muted_text_color']};
    --lp-border: {$t['border_color']};
    --lp-btn-bg: {$btnBg};
    --lp-btn-text: {$btnText};
    --lp-btn-border: {$btnBorder};
    --lp-btn-hover: {$t['button_hover_color']};
    --lp-font-heading: '{$t['heading_font']}', Georgia, serif;
    --lp-font-body: '{$t['body_font']}', -apple-system, BlinkMacSystemFont, sans-serif;
    --lp-font-nav: '{$t['nav_font']}', sans-serif;
    --lp-font-btn: '{$t['button_font']}', sans-serif;
    --lp-heading-scale: {$scaleFactor};
    --lp-body-size: {$t['body_size']}px;
    --lp-heading-weight: {$t['heading_weight']};
    --lp-body-weight: {$t['body_weight']};
    --lp-line-height: {$t['line_height']};
    --lp-heading-tracking: {$t['heading_letter_spacing']};
    --lp-eyebrow-tracking: {$t['eyebrow_letter_spacing']};
    --lp-container-max: {$t['container_max_width']}px;
    --lp-section-py: {$t['section_spacing']}px;
    --lp-section-py-mobile: {$t['section_spacing_mobile']}px;
    --lp-content-gap: {$t['content_spacing']}px;
    --lp-radius: {$t['border_radius']}px;
    --lp-btn-radius: {$t['button_radius']}px;
    --lp-card-radius: {$t['card_radius']}px;
    --lp-grid-gap: {$t['grid_gap']}px;
    --lp-header-min-h: {$t['header_height']}px;
    --lp-footer-py: {$t['footer_spacing']}px;
    --lp-btn-py: {$t['button_padding_y']}px;
    --lp-btn-px: {$t['button_padding_x']}px;
    --lp-btn-weight: {$t['button_font_weight']};
    --lp-btn-transform: {$btnTransform};
}
body {
    background-color: var(--lp-bg);
    color: var(--lp-body-color);
    font-family: var(--lp-font-body);
    font-size: var(--lp-body-size);
    font-weight: var(--lp-body-weight);
    line-height: var(--lp-line-height);
}
h1, h2, h3, h4, .font-serif {
    font-family: var(--lp-font-heading);
    color: var(--lp-heading-color);
    font-weight: var(--lp-heading-weight);
    letter-spacing: var(--lp-heading-tracking);
}
.lp-eyebrow {
    letter-spacing: var(--lp-eyebrow-tracking);
}
.container-luxury {
    max-width: var(--lp-container-max);
}
.lp-section {
    padding-top: var(--lp-section-py);
    padding-bottom: var(--lp-section-py);
}
@media (max-width: 767.98px) {
    .lp-section {
        padding-top: var(--lp-section-py-mobile);
        padding-bottom: var(--lp-section-py-mobile);
    }
}
.lp-nav-link {
    font-family: var(--lp-font-nav);
}
.btn-luxury {
    background-color: var(--lp-btn-bg);
    color: var(--lp-btn-text);
    border-color: var(--lp-btn-border);
    border-radius: var(--lp-btn-radius);
    padding: var(--lp-btn-py) var(--lp-btn-px);
    font-family: var(--lp-font-btn);
    font-weight: var(--lp-btn-weight);
    text-transform: var(--lp-btn-transform);
}
.btn-luxury:hover {
    background-color: var(--lp-btn-hover);
    border-color: var(--lp-btn-hover);
    color: #FFFFFF;
}
.btn-outline-luxury, .btn-gold, .btn-outline-ivory {
    border-radius: var(--lp-btn-radius);
    font-family: var(--lp-font-btn);
    font-weight: var(--lp-btn-weight);
    text-transform: var(--lp-btn-transform);
}
.lp-product-card {
    border-radius: var(--lp-card-radius);
}
CSS;
    }
}
