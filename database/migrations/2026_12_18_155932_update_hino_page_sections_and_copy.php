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
        if (! Schema::hasTable('pages') || ! Schema::hasColumn('pages', 'slug')) {
            return;
        }

        $page = DB::table('pages')->where('slug', 'hino')->first();
        if (! $page) {
            return;
        }

        $corporateWhatsapp = '595985204106';
        if (Schema::hasTable('settings') && Schema::hasColumn('settings', 'key') && Schema::hasColumn('settings', 'value')) {
            $configured = DB::table('settings')->where('key', 'contact_whatsapp')->value('value');
            if (is_string($configured) && trim($configured) !== '') {
                $corporateWhatsapp = preg_replace('/[^0-9]/', '', $configured) ?: '595985204106';
            }
        }

        $content = (string) ($page->content ?? '');

        // 1. Eliminar la sección 6 (Posventa Oficial Especializada / Talleres Certificados & Repuestos Genuinos Hino)
        $content = (string) preg_replace(
            '/\s*<!--\s*6\.\s*TALLERES CERTIFICADOS.*?<\/section>/is',
            '',
            $content
        );
        // Respaldo por si el comentario HTML fue editado desde el panel
        $content = (string) preg_replace(
            '/<section\b[^>]*>(?:(?!<\/section>).)*Posventa Oficial Especializada(?:(?!<\/section>).)*<\/section>/is',
            '',
            $content
        );

        // 2. Dejar un solo botón "CONTACTÁNOS" en la franja final apuntando al WhatsApp corporativo general
        $singleCtaButtons = '<div class="pt-4 flex flex-wrap items-center justify-center gap-4">' . "\n"
            . '                <a href="https://wa.me/' . $corporateWhatsapp . '?text=Hola%20CONSUR%2C%20solicito%20presupuesto%20para%20camiones%20HINO."' . "\n"
            . '                   target="_blank"' . "\n"
            . '                   class="inline-flex items-center gap-2.5 px-8 py-4 bg-[#eb0a1e] hover:bg-red-700 text-white text-xs font-bold uppercase tracking-widest shadow-lg shadow-red-600/25 transition-all">' . "\n"
            . '                    <i class="fab fa-whatsapp text-base"></i>' . "\n"
            . '                    <span>Contactános</span>' . "\n"
            . '                </a>' . "\n"
            . '            </div>';

        $content = (string) preg_replace(
            '/<div class="pt-4 flex flex-wrap items-center justify-center gap-4">.*?Hablar con un Asesor Hino.*?<\/div>/is',
            $singleCtaButtons,
            $content
        );

        // Actualizar también cualquier número antiguo de WhatsApp en /hino al corporativo general
        $content = str_replace('https://wa.me/595985804106', 'https://wa.me/' . $corporateWhatsapp, $content);

        // 3. Eliminar "los tres modelos oficiales disponibles en Paraguay" del subtítulo del Hero
        $content = str_replace(
            'Mayor fabricante japonés de camiones para servicio comercial. Máxima durabilidad, Soporte Total y los tres modelos oficiales disponibles en Paraguay.',
            'Mayor fabricante japonés de camiones para servicio comercial. Máxima durabilidad y Soporte Total.',
            $content
        );

        // 4. Reemplazar "Consur S.A." / "CONSUR S.A." por "CONSUR"
        $content = (string) preg_replace('/Consur\s+S\.A\./iu', 'CONSUR', $content);

        $updates = ['content' => $content];

        if (Schema::hasColumn('pages', 'subtitle')) {
            $updates['subtitle'] = 'Mayor fabricante japonés de camiones para servicio comercial. Máxima durabilidad y Soporte Total.';
        }

        if (Schema::hasColumn('pages', 'meta_title') && is_string($page->meta_title ?? null)) {
            $updates['meta_title'] = (string) preg_replace('/Consur\s+S\.A\./iu', 'CONSUR', $page->meta_title);
        }

        DB::table('pages')->where('id', $page->id)->update($updates);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Non-destructive editorial update to /hino page.
    }
};
