<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Page;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTitlesAndSitemapTest extends TestCase
{
    use RefreshDatabase;

    private function extractTitle(string $html): string
    {
        $matched = preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $m);
        $this->assertSame(1, $matched, 'Missing <title> tag in HTML response.');

        return html_entity_decode(trim($m[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    public function test_public_routes_have_clean_unique_seo_titles_without_sa_or_duplicates(): void
    {
        $this->seed(\Database\Seeders\PosventaPageSeeder::class);
        $this->seed(\Database\Seeders\HinoAndBikeRedesignSeeder::class);
        $this->seed(\Database\Seeders\SegurosPageSeeder::class);
        $this->seed(\Database\Seeders\LaEmpresaPageSeeder::class);

        $migration = require database_path('migrations/2026_12_19_142835_optimize_seo_meta_titles_and_descriptions.php');
        $migration->up();

        $toyota = Brand::firstOrCreate(['slug' => 'toyota'], ['name' => 'Toyota', 'is_active' => true]);
        $suv = VehicleCategory::firstOrCreate(['slug' => 'pickup'], ['name' => 'Pick-up', 'is_active' => true]);

        Vehicle::firstOrCreate(
            ['slug' => 'hilux-test-seo'],
            [
                'brand_id' => $toyota->id,
                'vehicle_category_id' => $suv->id,
                'condition' => '0km',
                'model' => 'Hilux',
                'version' => 'SRV 2.8',
                'year' => 2026,
                'status' => 'disponible',
            ]
        );

        Vehicle::firstOrCreate(
            ['slug' => 'rav4-usado-test-seo'],
            [
                'brand_id' => $toyota->id,
                'vehicle_category_id' => $suv->id,
                'condition' => 'usado',
                'model' => 'RAV4',
                'year' => 2024,
                'status' => 'disponible',
            ]
        );

        $routes = [
            '/',
            '/toyota',
            '/usados',
            '/catalogo',
            '/omoda-jaecoo',
            '/omoda-jaecoo/omoda-c5',
            '/omoda-jaecoo/omoda-e5',
            '/omoda-jaecoo/jaecoo-j5',
            '/omoda-jaecoo/jaecoo-j7',
            '/canam',
            '/seadoo',
            '/contacto',
            '/trabaja-con-nosotros',
            '/descubremas',
            '/novedades',
            '/posventa',
            '/hino',
            '/seguros',
            '/consur-bike',
            '/la-empresa',
            '/vehiculos/hilux-test-seo',
            '/vehiculos/rav4-usado-test-seo',
        ];

        $titles = [];
        foreach ($routes as $path) {
            $response = $this->get($path);
            $response->assertStatus(200);

            $title = $this->extractTitle($response->getContent());
            $titles[$path] = $title;

            $this->assertStringNotContainsStringIgnoringCase('S.A.', $title, "Route {$path} contains S.A. in <title>: {$title}");
            $consurCount = preg_match_all('/consur/i', $title);
            $this->assertSame(1, $consurCount, "Route {$path} should contain CONSUR exactly once in <title>, got: {$title}");
        }

        $this->assertNotSame($titles['/'], $titles['/usados']);
        $this->assertNotSame($titles['/'], $titles['/vehiculos/hilux-test-seo']);
        $this->assertNotSame($titles['/'], $titles['/vehiculos/rav4-usado-test-seo']);
        $this->assertStringContainsString('Hilux', $titles['/vehiculos/hilux-test-seo']);
        $this->assertStringContainsString('RAV4', $titles['/vehiculos/rav4-usado-test-seo']);
        $this->assertStringContainsString('Usados', $titles['/usados']);
    }

    public function test_sitemap_xml_returns_valid_xml_with_core_routes_and_vehicles(): void
    {
        $toyota = Brand::firstOrCreate(['slug' => 'toyota'], ['name' => 'Toyota', 'is_active' => true]);
        $cat = VehicleCategory::firstOrCreate(['slug' => 'suv'], ['name' => 'SUV', 'is_active' => true]);

        Vehicle::firstOrCreate(
            ['slug' => 'corolla-cross-seo'],
            [
                'brand_id' => $toyota->id,
                'vehicle_category_id' => $cat->id,
                'condition' => '0km',
                'model' => 'Corolla Cross',
                'year' => 2026,
                'status' => 'disponible',
            ]
        );

        $response = $this->get('/sitemap.xml');
        $response->assertStatus(200);
        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));
        $body = $response->getContent();
        $this->assertStringContainsString('<urlset', $body);
        $this->assertStringContainsString('/toyota</loc>', $body);
        $this->assertStringContainsString('/usados</loc>', $body);
        $this->assertStringContainsString('/omoda-jaecoo</loc>', $body);
        $this->assertStringContainsString('/posventa</loc>', $body);
        $this->assertStringContainsString('/vehiculos/corolla-cross-seo</loc>', $body);
    }
}
