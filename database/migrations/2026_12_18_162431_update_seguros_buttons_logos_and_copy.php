<?php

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
        if (! Schema::hasTable('pages') || ! Schema::hasColumn('pages', 'slug') || ! Schema::hasColumn('pages', 'content')) {
            return;
        }

        $page = DB::table('pages')->where('slug', 'seguros')->first();
        if (! $page || ! is_string($page->content)) {
            return;
        }

        $content = $page->content;

        // 1. Reemplazar textos de botones del hero
        $content = str_replace(
            [
                '<span>Solicitar Asesoría Ahora</span>',
                '<span>Ver Ramas de Cobertura</span>',
            ],
            [
                '<span>Contactános</span>',
                '<span>Cobertura</span>',
            ],
            $content
        );

        // 2. Actualizar totalItems del carrusel de aseguradoras de 7 a 6 y reorganizar los 6 logos (eliminando La Agrícola)
        $content = str_replace('totalItems: 7,', 'totalItems: 6,', $content);

        $orderedLogos = <<<'HTML'
                    <!-- 1. Royal Seguros -->
                    <div class="flex-shrink-0 px-4" :style="`width: ${100 / itemsPerPage}%;`">
                        <div class="h-28 border-b-2 border-transparent hover:border-red-600 bg-slate-50/70 dark:bg-white/[0.03] px-6 flex items-center justify-center transition-all duration-300 group">
                            <img src="/images/pages/seg-royal.png"
                                 alt="Royal Seguros"
                                 class="h-10 sm:h-11 w-auto object-contain transition-transform duration-300 group-hover:scale-105 dark:brightness-110">
                        </div>
                    </div>

                    <!-- 2. Sudameris Seguros -->
                    <div class="flex-shrink-0 px-4" :style="`width: ${100 / itemsPerPage}%;`">
                        <div class="h-28 border-b-2 border-transparent hover:border-red-600 bg-slate-50/70 dark:bg-white/[0.03] px-6 flex items-center justify-center transition-all duration-300 group">
                            <img src="/images/pages/seg-sudameris.png"
                                 alt="Sudameris Seguros"
                                 class="h-10 sm:h-11 w-auto object-contain transition-transform duration-300 group-hover:scale-105 dark:brightness-110">
                        </div>
                    </div>

                    <!-- 3. La Consolidada -->
                    <div class="flex-shrink-0 px-4" :style="`width: ${100 / itemsPerPage}%;`">
                        <div class="h-28 border-b-2 border-transparent hover:border-red-600 bg-slate-50/70 dark:bg-white/[0.03] px-6 flex items-center justify-center transition-all duration-300 group">
                            <img src="/images/pages/seg-consolidada.png"
                                 alt="La Consolidada de Seguros"
                                 class="h-10 sm:h-11 w-auto object-contain transition-transform duration-300 group-hover:scale-105 dark:brightness-110">
                        </div>
                    </div>

                    <!-- 4. Mapfre Seguros -->
                    <div class="flex-shrink-0 px-4" :style="`width: ${100 / itemsPerPage}%;`">
                        <div class="h-28 border-b-2 border-transparent hover:border-red-600 bg-slate-50/70 dark:bg-white/[0.03] px-6 flex items-center justify-center transition-all duration-300 group">
                            <img src="/images/pages/seg-mapfre.png"
                                 alt="Mapfre Seguros"
                                 class="h-10 sm:h-11 w-auto object-contain transition-transform duration-300 group-hover:scale-105 dark:brightness-110">
                        </div>
                    </div>

                    <!-- 5. Aseguradora del Este -->
                    <div class="flex-shrink-0 px-4" :style="`width: ${100 / itemsPerPage}%;`">
                        <div class="h-28 border-b-2 border-transparent hover:border-red-600 bg-slate-50/70 dark:bg-white/[0.03] px-6 flex items-center justify-center transition-all duration-300 group">
                            <img src="/images/pages/seg-deleste.png"
                                 alt="Aseguradora del Este"
                                 class="h-10 sm:h-11 w-auto object-contain transition-transform duration-300 group-hover:scale-105 dark:brightness-110">
                        </div>
                    </div>

                    <!-- 6. La Rural Seguros -->
                    <div class="flex-shrink-0 px-4" :style="`width: ${100 / itemsPerPage}%;`">
                        <div class="h-28 border-b-2 border-transparent hover:border-red-600 bg-slate-50/70 dark:bg-white/[0.03] px-6 flex items-center justify-center transition-all duration-300 group">
                            <img src="/images/pages/seg-aseguradora-5.png"
                                 alt="La Rural Seguros"
                                 class="h-10 sm:h-11 w-auto object-contain transition-transform duration-300 group-hover:scale-105 dark:brightness-110">
                        </div>
                    </div>
HTML;

        $content = (string) preg_replace_callback(
            '/(<div class="flex items-center transition-transform duration-500 ease-out"\s*:style="`transform: translateX\(-\$\{currentSlide \* \(100 \/ itemsPerPage\)\}%\);?`">).*?(<\/div>\s*<\/div>\s*<!--\s*Indicador de Paginación Lineal)/is',
            static fn (array $matches): string => $matches[1] . "\n\n" . $orderedLogos . "\n\n                " . $matches[2],
            $content
        );

        // 3. Eliminar "S.A." del texto de respaldo integral de CONSUR
        $content = (string) preg_replace(
            '/con el respaldo integral de CONSUR\s+S\.A\./iu',
            'con el respaldo integral de CONSUR.',
            $content
        );

        if ($content !== $page->content) {
            DB::table('pages')->where('id', $page->id)->update(['content' => $content]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Non-destructive editorial update to /seguros page.
    }
};
