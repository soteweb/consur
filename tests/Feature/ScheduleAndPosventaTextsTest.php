<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleAndPosventaTextsTest extends TestCase
{
    use RefreshDatabase;

    public function test_unified_schedule_and_posventa_texts_are_applied(): void
    {
        $expectedSchedule = 'Lunes a Viernes: 7:00 a 12:00 • 14:00 a 17:30 | Sábados: 7:30 a 12:00';

        $this->assertSame($expectedSchedule, Setting::get('schedule_info'));

        foreach (Branch::all() as $branch) {
            $this->assertSame('Lunes a Viernes: 7:00 a 12:00 • 14:00 a 17:30', $branch->schedule_weekdays);
            $this->assertSame('Sábados: 7:30 a 12:00', $branch->schedule_saturday);
        }

        $posventa = Page::where('slug', 'posventa')->first();
        $this->assertNotNull($posventa);
        $this->assertStringContainsString('<span>Contactános</span>', $posventa->content);
        $this->assertStringContainsString('Contact Center</span>', $posventa->content);
        $this->assertStringContainsString($expectedSchedule, $posventa->content);
        $this->assertStringNotContainsString('Consultar a Posventa', $posventa->content);
        $this->assertStringNotContainsString('WhatsApp Taller', $posventa->content);
        $this->assertStringNotContainsString('Casa Central Encarnación</span>', $posventa->content);
        $this->assertStringNotContainsString('Lun a Vie: 07:00 a 12:00 y 14:00 a 17:00 Hs', $posventa->content);
        $this->assertStringNotContainsString('14:00 a 17:00', $posventa->content);
        $this->assertStringNotContainsStringIgnoringCase('postventa', $posventa->content);
        $this->assertStringContainsString('/images/pages/rav4posventa.webp', $posventa->content);
        $this->assertStringNotContainsString('/images/pages/posventa-rav4.webp', $posventa->content);
        $this->assertStringContainsString('/images/pages/posventa-tallermovil.webp', $posventa->content);
        $this->assertStringNotContainsString('/images/home/consurmovil.webp', $posventa->content);
        $this->assertStringNotContainsString('/images/pages/posventa-tallermovil.jpg', $posventa->content);
        $this->assertStringNotContainsString('/images/toyota/frontservicios.png', $posventa->content);
        $this->assertStringNotContainsString('Técnicos altamente capacitados', $posventa->content);
        $this->assertStringContainsString('Tu primer mantenimiento debe realizarse 30 días después de la entrega de tu vehículo o al alcanzar los primeros 1.000 Km', $posventa->content);
        $this->assertStringContainsString('Verificación &bull; 21 Puntos Clave', $posventa->content);
        $this->assertStringContainsString('tu vehículo recibe atención precisa.', $posventa->content);
        $this->assertStringNotContainsString('Atención Inmediata &bull; 21 Puntos Clave', $posventa->content);
        $this->assertStringContainsString('CONSUR S.A.</strong> cuenta con el Servicio Técnico Oficial Toyota', $posventa->content);
        $this->assertStringContainsString('En <strong class="text-slate-900 dark:text-white font-medium">CONSUR</strong> cuidamos tu vehículo', $posventa->content);
        $this->assertStringNotContainsString('En <strong class="text-slate-900 dark:text-white font-medium">CONSUR S.A.</strong>', $posventa->content);
        $this->assertStringNotContainsString('CONSUR S.A.', (string) Setting::get('footer_copyright', ''));
        $this->assertStringNotContainsString('Excelencia Operativa', $posventa->content);
        $this->assertStringNotContainsString('Instalaciones de Taller y Mantenimiento Oficial en CONSUR', $posventa->content);
        $this->assertStringNotContainsString('Soluciones a Tu Medida', $posventa->content);
        $this->assertStringNotContainsString('Servicios Posventa', $posventa->content);
        $this->assertStringNotContainsString('Atención inmediata sin esperas, movilidad garantizada', $posventa->content);

        $response = $this->get('/posventa');
        $response->assertStatus(200);
        $response->assertSee($expectedSchedule);
        $response->assertSee('Contactános');
        $response->assertSee('Contact Center');
        $response->assertSee('/images/pages/rav4posventa.webp');
        $response->assertDontSee('Consultar a Posventa');
        $response->assertDontSee('WhatsApp Taller');
        $response->assertDontSee('Excelencia Operativa');
        $response->assertDontSee('Soluciones a Tu Medida');
    }

    public function test_posventa_rav4_migration_updates_existing_legacy_html_cleanly(): void
    {
        $posventa = Page::where('slug', 'posventa')->firstOrFail();
        $posventa->content = <<<'HTML'
<section>
    <div class="lg:col-span-5" data-aos="fade-left" data-aos-delay="150">
        <div class="relative overflow-hidden shadow-2xl border border-slate-200 dark:border-neutral-800 group">
            <img src="/images/toyota/frontservicios.png"
                 alt="Instalaciones de Taller y Servicios Oficiales CONSUR Toyota"
                 class="w-full h-auto object-cover transform group-hover:scale-105 transition-transform duration-700">
            <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-slate-950/95 via-slate-950/60 to-transparent p-6 border-t border-white/10">
                <span class="text-xs font-bold uppercase tracking-widest text-[#eb0a1e] block">
                    Excelencia Operativa
                </span>
                <span class="text-white text-sm font-semibold font-heading uppercase tracking-wide block mt-0.5">
                    Instalaciones de Taller y Mantenimiento Oficial en CONSUR
                </span>
            </div>
        </div>
    </div>
</section>
<section id="servicios-especializados">
    <!-- Encabezado Centrado -->
    <div class="text-center max-w-3xl mx-auto mb-16 space-y-3" data-aos="fade-up">
        <span class="text-xs font-bold uppercase tracking-[0.25em] text-[#eb0a1e] block">
            Soluciones a Tu Medida
        </span>
        <h2 class="text-3xl sm:text-4xl md:text-5xl font-light text-slate-900 dark:text-white font-heading uppercase tracking-normal">
            Servicios Posventa <span class="font-normal text-[#eb0a1e]">Especializados</span>
        </h2>
        <div class="w-16 h-1 bg-[#eb0a1e] mx-auto mt-4"></div>
        <p class="text-sm sm:text-base text-slate-500 dark:text-neutral-400 font-light max-w-3xl mx-auto pt-1">
            Atención inmediata sin esperas, movilidad garantizada mientras cuidamos de tu unidad y soporte técnico integral con respaldo oficial para toda la línea de vehículos <strong class="text-slate-800 dark:text-neutral-200 font-semibold">Toyota</strong>.
        </p>
    </div>
    <div class="grid">Box Exprés</div>
</section>
HTML;
        $posventa->save();

        $migration = require database_path('migrations/2026_12_17_132126_update_posventa_rav4_image_and_remove_specialized_heading.php');
        $migration->up();

        $posventa->refresh();

        $this->assertStringContainsString('/images/pages/posventa-rav4.webp', $posventa->content);
        $this->assertStringContainsString('<div class="grid">Box Exprés</div>', $posventa->content);
        $this->assertStringNotContainsString('/images/toyota/frontservicios.png', $posventa->content);
        $this->assertStringNotContainsString('Excelencia Operativa', $posventa->content);
        $this->assertStringNotContainsString('Instalaciones de Taller y Mantenimiento Oficial en CONSUR', $posventa->content);
        $this->assertStringNotContainsString('Soluciones a Tu Medida', $posventa->content);
        $this->assertStringNotContainsString('Servicios Posventa', $posventa->content);
        $this->assertStringNotContainsString('Atención inmediata sin esperas', $posventa->content);
        $this->assertSame(substr_count($posventa->content, '<div'), substr_count($posventa->content, '</div>'));
    }
}
