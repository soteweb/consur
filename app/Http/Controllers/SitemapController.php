<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Post;
use App\Models\Vehicle;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $staticPaths = [
            ['path' => '/', 'priority' => '1.0', 'changefreq' => 'daily'],
            ['path' => '/toyota', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['path' => '/usados', 'priority' => '0.9', 'changefreq' => 'daily'],
            ['path' => '/omoda-jaecoo', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['path' => '/omoda-jaecoo/omoda-c5', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['path' => '/omoda-jaecoo/omoda-e5', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['path' => '/omoda-jaecoo/jaecoo-j5', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['path' => '/omoda-jaecoo/jaecoo-j7', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['path' => '/hino', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['path' => '/canam', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['path' => '/seadoo', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['path' => '/seguros', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['path' => '/consur-bike', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['path' => '/posventa', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['path' => '/catalogo', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['path' => '/la-empresa', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['path' => '/novedades', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['path' => '/contacto', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['path' => '/trabaja-con-nosotros', 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['path' => '/descubremas', 'priority' => '0.7', 'changefreq' => 'monthly'],
        ];

        $urls = [];
        $seen = [];

        $addUrl = static function (string $loc, ?string $lastmod, string $changefreq, string $priority) use (&$urls, &$seen): void {
            $normalized = rtrim($loc, '/') ?: $loc;
            if (isset($seen[$normalized])) {
                return;
            }
            $seen[$normalized] = true;

            $urls[] = [
                'loc' => $loc,
                'lastmod' => $lastmod,
                'changefreq' => $changefreq,
                'priority' => $priority,
            ];
        };

        $staticSlugs = [];
        foreach ($staticPaths as $entry) {
            $addUrl(url($entry['path']), null, $entry['changefreq'], $entry['priority']);
            $slug = trim($entry['path'], '/');
            if ($slug !== '') {
                $staticSlugs[] = $slug;
            }
        }

        if (Schema::hasTable('vehicles')) {
            $vehicles = Vehicle::available()->select(['slug', 'updated_at'])->get();
            foreach ($vehicles as $vehicle) {
                $addUrl(
                    route('vehiculo.detalle', $vehicle->slug),
                    $vehicle->updated_at?->toAtomString(),
                    'weekly',
                    '0.8'
                );
            }
        }

        if (Schema::hasTable('posts')) {
            $posts = Post::published()->select(['slug', 'updated_at'])->get();
            foreach ($posts as $post) {
                $addUrl(
                    route('novedades.show', $post->slug),
                    $post->updated_at?->toAtomString(),
                    'monthly',
                    '0.7'
                );
            }
        }

        if (Schema::hasTable('pages')) {
            $pages = Page::published()->select(['slug', 'updated_at'])->get();
            foreach ($pages as $page) {
                if (in_array($page->slug, $staticSlugs, true)) {
                    continue;
                }
                $addUrl(
                    route('page.show', $page->slug),
                    $page->updated_at?->toAtomString(),
                    'monthly',
                    '0.6'
                );
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $item) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . e($item['loc']) . "</loc>\n";
            if (! empty($item['lastmod'])) {
                $xml .= '    <lastmod>' . e($item['lastmod']) . "</lastmod>\n";
            }
            $xml .= '    <changefreq>' . e($item['changefreq']) . "</changefreq>\n";
            $xml .= '    <priority>' . e($item['priority']) . "</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= "</urlset>\n";

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
