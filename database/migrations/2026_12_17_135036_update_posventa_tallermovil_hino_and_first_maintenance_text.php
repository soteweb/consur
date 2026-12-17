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

        // 1. Reemplazar imagen y contenedor de Taller Móvil por /images/pages/posventa-tallermovil.webp (16:10 object-cover)
        $content = preg_replace(
            '/<div class="aspect-\[16\/10\] overflow-hidden[^"]*">\s*<img\s+src="\/images\/(?:home\/consurmovil\.webp|pages\/posventa-tallermovil\.jpg)"[\s\S]*?<\/div>/u',
            '<div class="aspect-[16/10] overflow-hidden bg-slate-100 dark:bg-neutral-800 border-b border-slate-100 dark:border-neutral-800">' . "\n" .
            '                            <img src="/images/pages/posventa-tallermovil.webp"' . "\n" .
            '                                 alt="Taller Móvil CONSUR"' . "\n" .
            '                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">' . "\n" .
            '                        </div>',
            $content
        ) ?? $content;

        // Fallback directo por si el contenedor ya fue modificado manualmente
        $content = str_replace(
            ['/images/home/consurmovil.webp', '/images/pages/posventa-tallermovil.jpg'],
            '/images/pages/posventa-tallermovil.webp',
            $content
        );

        // 2. Reemplazar el párrafo "Técnicos altamente capacitados..." por el texto del primer mantenimiento gratuito
        $newParagraph = '<p>' . "\n" .
            '                                Tu primer mantenimiento debe realizarse 30 días después de la entrega de tu vehículo o al alcanzar los primeros 1.000 Km, lo que ocurra primero. Este mantenimiento no tendrá ningún costo adicional. Es importante que coordines y programes la revisión del primer mes con el Asesor Comercial o Asesor de Servicio en el momento de la entrega de tu vehículo.' . "\n" .
            '                            </p>';

        $content = preg_replace(
            '/<p>\s*<strong[^>]*>Técnicos altamente capacitados<\/strong>[\s\S]*?<\/p>/u',
            $newParagraph,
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
        // No destructivo
    }
};
