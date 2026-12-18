<?php

namespace Tests\Feature;

use App\Livewire\Frontend\OmodaJaecoo;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LocalizedMediaAssetsTest extends TestCase
{
    use RefreshDatabase;

    public function test_omoda_jaecoo_pages_use_only_local_images_and_fonts(): void
    {
        $landing = $this->get('/omoda-jaecoo');
        $landing->assertStatus(200);
        $landing->assertDontSee('omodajaecoo.com.py');
        $landing->assertDontSee('images.unsplash.com');
        $landing->assertDontSee('consur.com.py/wp-content');
        $landing->assertSee('/images/omoda-jaecoo/blobs/hero-2-e7e441e3.webp');
        $landing->assertSee('Servicio Posventa');
        $landing->assertSee('Diagnóstico y evaluación de tu vehículo');
        $landing->assertSee('Contactános');
        $landing->assertDontSee('Servicio Técnico &amp; Posventa Oficial');
        $landing->assertDontSee('Posventa OMODA &amp; JAECOO');
        $landing->assertDontSee('Consultar por WhatsApp');
        $landing->assertDontSee('en Paraguay con el respaldo de');
        $landing->assertSee('Vehículos, repuestos y accesorios con <strong>garantía y respaldo CONSUR</strong>', false);
        $landing->assertDontSee('Vehículos y productos con <strong>Garantía Oficial, Taller Móvil y Servicio Posventa CONSUR S.A.</strong>', false);
        $landing->assertSee('id="widget-chattigo"', false);
        $landing->assertSee('title="consur6572-13550-webchat@wc"', false);
        $landing->assertDontSee('¿En qué te ayudamos?');

        foreach (array_keys((new OmodaJaecoo())->getModelsCatalog()) as $slug) {
            $response = $this->get('/omoda-jaecoo/' . $slug);
            $response->assertStatus(200);
            $response->assertDontSee('omodajaecoo.com.py');
            $response->assertDontSee('images.unsplash.com');
            $response->assertDontSee('consur.com.py/wp-content');
        }
    }

    public function test_all_omoda_jaecoo_catalog_images_exist_locally(): void
    {
        $catalog = (new OmodaJaecoo())->getModelsCatalog();
        $checked = 0;

        $checkValue = function (mixed $value) use (&$checkValue, &$checked): void {
            if (is_array($value)) {
                foreach ($value as $item) {
                    $checkValue($item);
                }

                return;
            }

            if (! is_string($value)) {
                return;
            }

            $this->assertStringNotContainsString('omodajaecoo.com.py', $value);

            if (str_starts_with($value, '/images/omoda-jaecoo/')) {
                $path = (string) parse_url($value, PHP_URL_PATH);
                $this->assertFileExists(public_path(ltrim($path, '/')));
                $checked++;
            }
        };

        $checkValue($catalog);
        $this->assertGreaterThanOrEqual(60, $checked);
    }

    public function test_usados_catalog_has_no_unsplash_dependency(): void
    {
        $response = $this->get('/usados');
        $response->assertStatus(200);
        $response->assertDontSee('images.unsplash.com');
        $response->assertSee('/images/backgrounds/bg-1492144534655-ae79c964c9d7.webp');
    }

    public function test_catalog_page_uses_consur_without_sa_and_removes_cta_section(): void
    {
        $response = $this->get('/catalogo');
        $response->assertStatus(200);
        $response->assertSee('Catálogo <span class="font-normal text-[#eb0a1e]">CONSUR</span>', false);
        $response->assertSee('Contactános');
        $response->assertSee('bg-[#f5f5f4]');
        $response->assertSee('bg-[#eaeae8]');
        $response->assertDontSee('Consultar Modelo');
        $response->assertDontSee('Catálogo <span class="font-normal text-[#eb0a1e]">CONSUR S.A.</span>', false);
        $response->assertDontSee('Atención Personalizada CONSUR S.A.');
        $response->assertDontSee('¿Te interesó algún vehículo o promoción del catálogo?');
    }

    public function test_hino_page_updates_hero_copy_removes_posventa_section_and_unifies_cta(): void
    {
        $this->seed(\Database\Seeders\HinoAndBikeRedesignSeeder::class);

        $migration = require database_path('migrations/2026_12_18_155932_update_hino_page_sections_and_copy.php');
        $migration->up();

        $migration2 = require database_path('migrations/2026_12_18_160537_update_hino_cta_paragraph_copy.php');
        $migration2->up();

        $hino = \App\Models\Page::where('slug', 'hino')->firstOrFail();
        $this->assertStringNotContainsString('Consur S.A.', (string) $hino->content);
        $this->assertStringNotContainsString('CONSUR S.A.', (string) $hino->content);
        $this->assertStringNotContainsString('corporativos de', (string) $hino->content);
        $this->assertStringNotContainsString('wa.me/595985804106', (string) $hino->content);

        $response = $this->get('/hino');
        $response->assertStatus(200);
        $response->assertSee('Mayor fabricante japonés de camiones para servicio comercial. Máxima durabilidad y Soporte Total.');
        $response->assertSee('Contactate con nuestros asesores comerciales y recibí una cotización');
        $response->assertDontSee('los tres modelos oficiales disponibles en Paraguay');
        $response->assertDontSee('Posventa Oficial Especializada');
        $response->assertDontSee('Talleres Certificados & Repuestos Genuinos Hino');
        $response->assertDontSee('Hablar con un Asesor Hino');
        $response->assertDontSee('Llamar al +595 71 204 106');
        $response->assertSee('https://wa.me/595985204106');
        $response->assertSee('<span>Contactános</span>', false);
    }

    public function test_seguros_page_updates_buttons_logo_order_and_consur_copy(): void
    {
        $this->seed(\Database\Seeders\SegurosPageSeeder::class);

        $migration = require database_path('migrations/2026_12_18_162431_update_seguros_buttons_logos_and_copy.php');
        $migration->up();

        $seguros = \App\Models\Page::where('slug', 'seguros')->firstOrFail();
        $html = (string) $seguros->content;

        $this->assertStringContainsString('<span>Contactános</span>', $html);
        $this->assertStringContainsString('<span>Cobertura</span>', $html);
        $this->assertStringNotContainsString('Solicitar Asesoría Ahora', $html);
        $this->assertStringNotContainsString('Ver Ramas de Cobertura', $html);
        $this->assertStringNotContainsString('seg-laagricola.png', $html);
        $this->assertStringNotContainsString('La Agrícola', $html);
        $this->assertStringContainsString('totalItems: 6,', $html);
        $this->assertStringContainsString('con el respaldo integral de CONSUR.', $html);
        $this->assertStringNotContainsString('CONSUR S.A.', $html);
        $this->assertStringNotContainsString('Consur S.A.', $html);

        $order = [
            '/images/pages/seg-royal.png',
            '/images/pages/seg-sudameris.png',
            '/images/pages/seg-consolidada.png',
            '/images/pages/seg-mapfre.png',
            '/images/pages/seg-deleste.png',
            '/images/pages/seg-aseguradora-5.png',
        ];

        $prevPos = -1;
        foreach ($order as $logo) {
            $pos = strpos($html, $logo);
            $this->assertNotFalse($pos, "Missing logo: {$logo}");
            $this->assertGreaterThan($prevPos, $pos, "Logo out of order: {$logo}");
            $prevPos = $pos;
        }
    }

    public function test_localization_migration_replaces_legacy_external_urls_in_database(): void
    {
        Setting::set('logo_image_url', 'https://consur.com.py/wp-content/uploads/2019/07/logoconsurweb.png', 'branding');
        Setting::set('sec_posventa_image', 'https://images.unsplash.com/photo-1486006920555-c77dce18193b?auto=format&fit=crop&q=80&w=1200', 'home');

        DB::table('site_sections')->updateOrInsert(
            ['key' => 'usados_banner_test_localization'],
            [
                'name' => 'Test Localization',
                'sort_order' => 99,
                'is_visible' => true,
                'content' => json_encode([
                    'background_image' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&q=80&w=1920',
                ], JSON_THROW_ON_ERROR),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $migration = require database_path('migrations/2026_12_18_105625_localize_external_images_and_consur_wp_assets.php');
        $migration->up();

        $this->assertSame('/images/logoconsurweb.png', Setting::get('logo_image_url'));
        $this->assertSame('/images/home/consurmovil.webp', Setting::get('sec_posventa_image'));

        $sectionContent = DB::table('site_sections')
            ->where('key', 'usados_banner_test_localization')
            ->value('content');

        $decoded = json_decode((string) $sectionContent, true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame('/images/backgrounds/bg-1492144534655-ae79c964c9d7.webp', $decoded['background_image']);
    }
}
