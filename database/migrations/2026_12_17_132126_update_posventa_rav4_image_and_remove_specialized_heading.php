<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('pages')) {
            return;
        }

        $posventa = Page::where('slug', 'posventa')->first();
        if (!$posventa || !is_string($posventa->content)) {
            return;
        }

        $content = $posventa->content;

        // 1. Reemplazar imagen frontservicios.png por posventa-rav4.webp manteniendo estilo y eliminando el overlay de "Excelencia Operativa"
        $content = preg_replace(
            '/<div class="relative overflow-hidden shadow-2xl border border-slate-200 dark:border-neutral-800 group">\s*<img\s+src="\/images\/toyota\/frontservicios\.png"[\s\S]*?<\/div>\s*<\/div>/u',
            '<div class="relative overflow-hidden shadow-2xl border border-slate-200 dark:border-neutral-800 group">' . "\n" .
            '                        <img src="/images/pages/posventa-rav4.webp"' . "\n" .
            '                             alt="Toyota RAV4 – Servicio Posventa Oficial CONSUR"' . "\n" .
            '                             class="w-full aspect-[4/3] object-cover object-center transform group-hover:scale-105 transition-transform duration-700">' . "\n" .
            '                    </div>',
            $content
        ) ?? $content;

        // Fallback por si el overlay ya hubiese sido modificado o no coincidiera exactamente
        $content = str_replace('/images/toyota/frontservicios.png', '/images/pages/posventa-rav4.webp', $content);
        $content = preg_replace(
            '/<div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-slate-950\/95 via-slate-950\/60 to-transparent p-6 border-t border-white\/10">[\s\S]*?Excelencia Operativa[\s\S]*?<\/div>/u',
            '',
            $content
        ) ?? $content;

        // 2. Eliminar el encabezado completo "Soluciones a Tu Medida / Servicios Posventa Especializados / Atención inmediata..."
        $content = preg_replace(
            '/(?:<!--\s*Encabezado Centrado\s*-->\s*)?<div class="text-center max-w-3xl mx-auto mb-16 space-y-3"[^>]*>[\s\S]*?Soluciones a Tu Medida[\s\S]*?<\/p>\s*<\/div>\s*/u',
            '',
            $content
        ) ?? $content;

        $posventa->content = $content;
        $posventa->save();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Migración de actualización de contenido (no destructiva)
    }
};
