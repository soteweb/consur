<?php

use App\Models\Branch;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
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

        // 1. Asegurar horario unificado en configuración global y en todas las sucursales
        if (Schema::hasTable('settings')) {
            Setting::set('schedule_info', $unifiedSchedule, 'general');
        }

        if (Schema::hasTable('branches')) {
            Branch::query()->update([
                'schedule_weekdays' => $weekdaysSchedule,
                'schedule_saturday' => $saturdaySchedule,
            ]);
        }

        // 2. Actualizar página /posventa en base de datos
        if (Schema::hasTable('pages')) {
            $posventa = Page::where('slug', 'posventa')->first();
            if ($posventa && is_string($posventa->content)) {
                $content = $posventa->content;

                // Reemplazar contenedor e imagen de Taller Móvil por /images/home/consurmovil.webp (object-contain)
                $content = preg_replace(
                    '/<div class="aspect-\[16\/10\] overflow-hidden bg-slate-100 dark:bg-neutral-800 border-b border-slate-100 dark:border-neutral-800">\s*<img\s+src="\/images\/pages\/posventa-tallermovil\.jpg"[\s\S]*?<\/div>/u',
                    '<div class="aspect-[16/10] overflow-hidden bg-gradient-to-b from-slate-50 to-slate-100 dark:from-neutral-800 dark:to-neutral-900 border-b border-slate-100 dark:border-neutral-800 flex items-center justify-center p-4">' . "\n" .
                    '                            <img src="/images/home/consurmovil.webp"' . "\n" .
                    '                                 alt="Taller Móvil CONSUR"' . "\n" .
                    '                                 class="w-full h-full object-contain drop-shadow-xl group-hover:scale-105 transition-transform duration-700">' . "\n" .
                    '                        </div>',
                    $content
                ) ?? $content;

                // Fallback directo sobre la ruta de imagen si el contenedor ya había cambiado
                $content = str_replace('/images/pages/posventa-tallermovil.jpg', '/images/home/consurmovil.webp', $content);

                // Asegurar horario exacto en TODAS las tarjetas de sucursales dentro de /posventa
                $content = preg_replace(
                    '/(<i class="far fa-clock text-\[#eb0a1e\] mr-1"><\/i>\s*<span>)[^<]+(<\/span>)/u',
                    '$1' . $unifiedSchedule . '$2',
                    $content
                ) ?? $content;

                // Asegurar horario exacto en la franja inferior de /posventa
                $content = preg_replace(
                    '/(<span class="text-\[10px\] font-bold uppercase tracking-wider text-slate-400 block">Horario de Atención<\/span>\s*<span class="font-medium text-white">)[^<]+(<\/span>)/u',
                    '$1' . $unifiedSchedule . '$2',
                    $content
                ) ?? $content;

                $posventa->content = $content;
                $posventa->save();
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No destructivo
    }
};
