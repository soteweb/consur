<?php

use App\Models\Branch;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $unifiedSchedule = 'Lunes a Viernes: 7:00 a 12:00 • 14:00 a 17:00 | Sábados: 7:30 a 12:00';
        $weekdaysSchedule = 'Lunes a Viernes: 7:00 a 12:00 • 14:00 a 17:00';
        $saturdaySchedule = 'Sábados: 7:30 a 12:00';

        // 1. Unificar horario global (Footer, Detalle de Vehículo, Descubre Más, etc.)
        if (Schema::hasTable('settings')) {
            Setting::set('schedule_info', $unifiedSchedule, 'general');
        }

        // 2. Unificar horarios en todas las sucursales
        if (Schema::hasTable('branches')) {
            Branch::query()->update([
                'schedule_weekdays' => $weekdaysSchedule,
                'schedule_saturday' => $saturdaySchedule,
            ]);
        }

        // 3. Actualizar textos y horarios en la página /posventa
        if (Schema::hasTable('pages')) {
            $posventa = Page::where('slug', 'posventa')->first();
            if ($posventa && is_string($posventa->content)) {
                $content = $posventa->content;

                // Botón del Hero: "Consultar a Posventa" -> "Contactános"
                $content = str_replace(
                    ['Consultar a Posventa', 'CONSULTAR A POSVENTA'],
                    ['Contactános', 'CONTACTÁNOS'],
                    $content
                );

                // Etiqueta junto al teléfono en la barra inferior: "Casa Central Encarnación" -> "Contact Center"
                $content = str_replace(
                    [
                        '<span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Casa Central Encarnación</span>',
                        '<span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Casa Central Encarnacion</span>',
                    ],
                    '<span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Contact Center</span>',
                    $content
                );

                // Botón de WhatsApp en la barra inferior: "WhatsApp Taller" -> "Contactános"
                $content = str_replace(
                    ['WhatsApp Taller', 'WHATSAPP TALLER'],
                    ['Contactános', 'CONTACTÁNOS'],
                    $content
                );

                // Horarios en tarjetas de sucursales y barra inferior dentro de /posventa
                $content = str_replace(
                    [
                        'Lun a Vie: 07:00 a 12:00 y 14:00 a 17:00 Hs',
                        'Lun a Vie 07:00 a 17:30 Hs',
                        'Lun a Vie: 07:00 a 12:00 y 14:00 a 17:00 &bull; Sáb: 07:30 a 12:00',
                        'Lunes a Viernes: 7:00 a 12:00 - 14:00 a 17:00 | Sábados: 7:30 a 12:00',
                    ],
                    $unifiedSchedule,
                    $content
                );

                $posventa->content = $content;
                $posventa->save();
            }
        }

        // 4. Normalizar cualquier ocurrencia de "Postventa" a "Posventa" en contenido de BD
        $tableColumns = [
            'pages' => ['title', 'subtitle', 'content', 'meta_title', 'meta_description'],
            'posts' => ['title', 'excerpt', 'content'],
            'settings' => ['value', 'label'],
            'sliders' => ['tag', 'title', 'description', 'button_text', 'button_secondary_text'],
            'site_sections' => ['name', 'content'],
            'menus' => ['title'],
            'brands' => ['description'],
            'testimonials' => ['comment'],
            'vehicles' => ['description', 'custom_html'],
        ];

        $search = ['Postventa', 'POSTVENTA', 'postventa'];
        $replace = ['Posventa', 'POSVENTA', 'posventa'];

        foreach ($tableColumns as $table => $columns) {
            if (!Schema::hasTable($table)) {
                continue;
            }

            $existingColumns = array_values(array_filter(
                $columns,
                static fn (string $column): bool => Schema::hasColumn($table, $column)
            ));

            if (empty($existingColumns) || !Schema::hasColumn($table, 'id')) {
                continue;
            }

            $rows = DB::table($table)->select(array_merge(['id'], $existingColumns))->get();
            foreach ($rows as $row) {
                $updates = [];
                foreach ($existingColumns as $column) {
                    $value = $row->{$column};
                    if (is_string($value) && stripos($value, 'postventa') !== false) {
                        $updates[$column] = str_replace($search, $replace, $value);
                    }
                }

                if (!empty($updates)) {
                    DB::table($table)->where('id', $row->id)->update($updates);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Migración de normalización de contenido (no destructiva)
    }
};
