<?php

namespace App\Controllers;

class SeoController extends BaseController
{
    public function sitemap()
    {
        $db   = db_connect();
        $urls = [
            ['loc' => base_url(),       'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => base_url('catalog'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => base_url('brands'),  'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => base_url('blog'),    'priority' => '0.8', 'changefreq' => 'weekly'],
        ];

        $products = $db->table('products')->select('slug, updated_at')->where('is_active', 1)->get()->getResultArray();
        foreach ($products as $p) {
            $urls[] = [
                'loc'        => base_url('product/' . $p['slug']),
                'lastmod'    => date('Y-m-d', strtotime($p['updated_at'] ?: 'now')),
                'priority'   => '0.9',
                'changefreq' => 'weekly',
            ];
        }

        $categories = $db->table('categories')->select('slug')->where('is_active', 1)->get()->getResultArray();
        foreach ($categories as $c) {
            $urls[] = [
                'loc'        => base_url('catalog?category=' . urlencode($c['slug'])),
                'priority'   => '0.7',
                'changefreq' => 'weekly',
            ];
        }

        $pages = $db->table('pages')->select('slug, page_type, updated_at')->where('is_published', 1)->get()->getResultArray();
        foreach ($pages as $pg) {
            $prefix = $pg['page_type'] === 'article' ? 'blog/' : 'page/';
            $urls[] = [
                'loc'        => base_url($prefix . $pg['slug']),
                'lastmod'    => date('Y-m-d', strtotime($pg['updated_at'] ?: 'now')),
                'priority'   => '0.7',
                'changefreq' => 'monthly',
            ];
        }

        $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1, 'UTF-8') . "</loc>\n";
            if (! empty($u['lastmod'])) {
                $xml .= '    <lastmod>' . $u['lastmod'] . "</lastmod>\n";
            }
            $xml .= '    <changefreq>' . $u['changefreq'] . "</changefreq>\n";
            $xml .= '    <priority>' . $u['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= "</urlset>\n";

        return $this->response->setHeader('Content-Type', 'application/xml; charset=UTF-8')->setBody($xml);
    }
}
