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
        $expectedSchedule = 'Lunes a Viernes: 7:00 a 12:00 • 14:00 a 17:00 | Sábados: 7:30 a 12:00';

        $this->assertSame($expectedSchedule, Setting::get('schedule_info'));

        foreach (Branch::all() as $branch) {
            $this->assertSame('Lunes a Viernes: 7:00 a 12:00 • 14:00 a 17:00', $branch->schedule_weekdays);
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
        $this->assertStringNotContainsStringIgnoringCase('postventa', $posventa->content);

        $response = $this->get('/posventa');
        $response->assertStatus(200);
        $response->assertSee($expectedSchedule);
        $response->assertSee('Contactános');
        $response->assertSee('Contact Center');
        $response->assertDontSee('Consultar a Posventa');
        $response->assertDontSee('WhatsApp Taller');
    }
}
