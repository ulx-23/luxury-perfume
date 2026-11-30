<?php

namespace App\Services;

class HtmlSanitizerService
{
    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 'ul', 'ol', 'li',
        'h2', 'h3', 'h4', 'h5', 'blockquote', 'span', 'a', 'hr',
    ];

    /**
     * Sanitize rich HTML content against XSS while preserving editorial formatting.
     */
    public static function sanitizeRichHtml(?string $html): string
    {
        $raw = trim((string) $html);
        if ($raw === '') {
            return '';
        }

        // Remove dangerous blocks together with their inner contents first
        $raw = preg_replace('#<(script|style|iframe|object|embed|form|svg|math|meta|link)[^>]*>.*?</\1>#is', '', $raw) ?? $raw;
        $raw = preg_replace('#<(script|style|iframe|object|embed|form|input|button|textarea|meta|link)[^>]*\/?>#is', '', $raw) ?? $raw;

        $allowedTagStr = '<' . implode('><', self::ALLOWED_TAGS) . '>';
        $clean         = strip_tags($raw, $allowedTagStr);

        if (! class_exists(\DOMDocument::class)) {
            $clean = preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? $clean;
            $clean = preg_replace('/javascript\s*:/i', '', $clean) ?? $clean;
            return $clean;
        }

        $prev = libxml_use_internal_errors(true);
        $dom  = new \DOMDocument('1.0', 'UTF-8');
        $dom->loadHTML('<?xml encoding="utf-8" ?><div id="__lp_root">' . $clean . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        $root = $dom->getElementById('__lp_root');
        if (! $root) {
            return esc(strip_tags($raw));
        }

        self::cleanNode($root);

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $dom->saveHTML($child);
        }

        return trim($out);
    }

    private static function cleanNode(\DOMNode $node): void
    {
        if (! $node->hasChildNodes()) {
            return;
        }

        $children = [];
        foreach ($node->childNodes as $c) {
            $children[] = $c;
        }

        foreach ($children as $child) {
            if ($child instanceof \DOMElement) {
                $tag = strtolower($child->tagName);
                if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                    $node->removeChild($child);
                    continue;
                }

                $attrNames = [];
                foreach ($child->attributes as $attr) {
                    $attrNames[] = $attr->name;
                }

                foreach ($attrNames as $aName) {
                    $lower = strtolower($aName);
                    if ($tag === 'a' && in_array($lower, ['href', 'target', 'title'], true)) {
                        if ($lower === 'href') {
                            $href = trim($child->getAttribute($aName));
                            if (! self::isSafeUrl($href)) {
                                $child->setAttribute('href', '#');
                            }
                        } elseif ($lower === 'target') {
                            $target = $child->getAttribute($aName) === '_blank' ? '_blank' : '_self';
                            $child->setAttribute('target', $target);
                            if ($target === '_blank') {
                                $child->setAttribute('rel', 'noopener noreferrer');
                            }
                        }
                    } elseif ($lower === 'class') {
                        $cls = preg_replace('/[^a-zA-Z0-9_\-\s]/', '', $child->getAttribute($aName)) ?? '';
                        $child->setAttribute('class', trim($cls));
                    } else {
                        $child->removeAttribute($aName);
                    }
                }
            }
            self::cleanNode($child);
        }
    }

    public static function isSafeUrl(?string $url): bool
    {
        $u = trim((string) $url);
        if ($u === '' || $u === '#') {
            return true;
        }
        if (str_starts_with($u, '/') && ! str_starts_with($u, '//')) {
            return true;
        }
        if (preg_match('#^https?://#i', $u)) {
            return true;
        }
        if (preg_match('#^(mailto:|tel:)#i', $u)) {
            return true;
        }
        // Relative internal route e.g. "catalog?category=parfum-pria"
        if (! str_contains($u, ':') && ! str_starts_with($u, '//')) {
            return true;
        }
        return false;
    }

    public static function sanitizeUrl(?string $url, string $default = ''): string
    {
        $u = trim((string) $url);
        return self::isSafeUrl($u) ? $u : $default;
    }

    /**
     * Allowlist-validated YouTube / Vimeo embed URL extractor.
     */
    public static function extractSafeVideoEmbedUrl(?string $input): string
    {
        $url = trim((string) $input);
        if ($url === '') {
            return '';
        }

        // YouTube watch / short / embed
        if (preg_match('~(?:youtube(?:-nocookie)?\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([a-zA-Z0-9_-]{11})~', $url, $m)) {
            return 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?rel=0';
        }

        // Vimeo
        if (preg_match('~vimeo\.com/(?:video/)?([0-9]{6,12})~', $url, $m)) {
            return 'https://player.vimeo.com/video/' . $m[1];
        }

        return '';
    }

    public static function sanitizeColor(?string $color, string $default = '#151515'): string
    {
        $c = trim((string) $color);
        if (preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $c)) {
            return strtoupper($c);
        }
        if ($c === 'transparent') {
            return 'transparent';
        }
        return $default;
    }
}
