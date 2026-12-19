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
        if (Schema::hasTable('pages') && Schema::hasColumn('pages', 'slug')) {
            $pagesSeo = [
                'posventa' => [
                    'meta_title' => 'Posventa y Taller Oficial Toyota | CONSUR',
                    'meta_description' => 'Servicio técnico oficial Toyota en Paraguay: mantenimiento preventivo, Box Exprés, Taller Móvil, repuestos legítimos y Garantía Toyota 10 en CONSUR.',
                ],
                'hino' => [
                    'meta_title' => 'Camiones HINO en Paraguay | CONSUR',
                    'meta_description' => 'Concesionario oficial de camiones HINO (Grupo Toyota) en Paraguay. Modelos Serie 200, 300 y 500 con Garantía y Soporte Total en CONSUR.',
                ],
                'seguros' => [
                    'meta_title' => 'CONSUR Broker de Seguros | Pólizas en Paraguay',
                    'meta_description' => 'Pólizas personales, vehiculares, hogar y empresariales junto a las principales aseguradoras del Paraguay con el respaldo de CONSUR.',
                ],
                'consur-bike' => [
                    'meta_title' => 'CONSUR Bike – Bicicletas y Accesorios',
                    'meta_description' => 'Bicicletas Specialized, e-bikes, repuestos, taller especializado y escuela de ciclismo en CONSUR Bike, Encarnación.',
                ],
                'la-empresa' => [
                    'meta_title' => 'La Empresa – Trayectoria y Sucursales | CONSUR',
                    'meta_description' => 'Conocé la historia, valores y red de sucursales de CONSUR, concesionaria oficial Toyota en Encarnación, Itapúa y Misiones.',
                ],
                'garantia-y-seguros' => [
                    'meta_title' => 'Garantía Oficial Toyota y Seguros | CONSUR',
                ],
                'terminos-y-condiciones' => [
                    'meta_title' => 'Términos y Condiciones | CONSUR',
                ],
                'omoda-jaecoo' => [
                    'meta_title' => 'OMODA & JAECOO Paraguay | CONSUR',
                ],
                'toyota' => [
                    'meta_title' => 'Toyota 0 Km en Paraguay | CONSUR',
                ],
                'trabaja-con-nosotros' => [
                    'meta_title' => 'Trabajá con Nosotros | CONSUR',
                ],
            ];

            $hasMetaTitle = Schema::hasColumn('pages', 'meta_title');
            $hasMetaDesc = Schema::hasColumn('pages', 'meta_description');

            foreach ($pagesSeo as $slug => $data) {
                $updates = [];
                if ($hasMetaTitle && isset($data['meta_title'])) {
                    $updates['meta_title'] = $data['meta_title'];
                }
                if ($hasMetaDesc && isset($data['meta_description'])) {
                    $updates['meta_description'] = $data['meta_description'];
                }
                if ($updates !== []) {
                    DB::table('pages')->where('slug', $slug)->update($updates);
                }
            }
        }

        if (Schema::hasTable('posts') && Schema::hasColumn('posts', 'id') && Schema::hasColumn('posts', 'meta_title')) {
            $posts = DB::table('posts')
                ->select(['id', 'meta_title'])
                ->whereNotNull('meta_title')
                ->get();

            foreach ($posts as $post) {
                if (! is_string($post->meta_title) || $post->meta_title === '') {
                    continue;
                }

                $updated = (string) preg_replace('/Consur\s+S\.A\./iu', 'CONSUR', $post->meta_title);
                if ($updated !== $post->meta_title) {
                    DB::table('posts')->where('id', $post->id)->update(['meta_title' => $updated]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Non-destructive SEO metadata update.
    }
};
