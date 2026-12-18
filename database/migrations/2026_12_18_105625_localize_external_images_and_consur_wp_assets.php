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
        $urlMap = [
            // Consur WP legacy assets -> local assets
            'https://consur.com.py/wp-content/uploads/2019/07/logoconsurweb.png' => '/images/logoconsurweb.png',
            'https://consur.com.py/wp-content/uploads/2019/07/logoconsurweb-white.png' => '/images/logoconsurweb-white.png',
            'https://consur.com.py/wp-content/uploads/2025/10/agya-slider.jpg' => '/images/sliders/agya-slider.webp',
            'https://consur.com.py/wp-content/uploads/2025/10/Agya_brochure.pdf' => '/catalogos/toyota/Agya_brochure.pdf',
            'https://consur.com.py/wp-content/uploads/2026/07/Rav4-2026-CONSUR2026.pdf' => '/catalogos/toyota/Rav4-2026-CONSUR2026.pdf',

            // Unsplash backgrounds & stock photos -> local WebP
            'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&q=80&w=1920' => '/images/backgrounds/bg-1492144534655-ae79c964c9d7.webp',
            'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=800&q=80' => '/images/backgrounds/bg-1544551763-46a013bb70d5.webp',
            'https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&w=800&q=80' => '/images/backgrounds/bg-1563245372-f21724e3856d.webp',
            'https://images.unsplash.com/photo-1544551763-77ef2d0cfc6c?auto=format&fit=crop&w=800&q=80' => '/images/backgrounds/bg-1544551763-77ef2d0cfc6c.webp',
            'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&q=80&w=1920' => '/images/backgrounds/bg-1533473359331-0135ef1b58bf.webp',
            'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&q=80&w=1200' => '/images/backgrounds/bg-1533473359331-0135ef1b58bf.webp',
            'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=800&q=80' => '/images/backgrounds/bg-1533473359331-0135ef1b58bf.webp',
            'https://images.unsplash.com/photo-1517524008697-84bbe3c3fd98?auto=format&fit=crop&w=800&q=80' => '/images/backgrounds/bg-1517524008697-84bbe3c3fd98.webp',
            'https://images.unsplash.com/photo-1520340356584-f9917d1eea6f?auto=format&fit=crop&w=800&q=80' => '/images/backgrounds/bg-1520340356584-f9917d1eea6f.webp',
            'https://images.unsplash.com/photo-1485965120184-e220f721d03e?auto=format&fit=crop&q=80&w=1920' => '/images/backgrounds/bg-1485965120184-e220f721d03e.webp',
            'https://images.unsplash.com/photo-1485965120184-e220f721d03e?auto=format&fit=crop&w=800&q=80' => '/images/backgrounds/bg-1485965120184-e220f721d03e.webp',
            'https://images.unsplash.com/photo-1571068316344-75bc76f77890?auto=format&fit=crop&w=800&q=80' => '/images/backgrounds/bg-1571068316344-75bc76f77890.webp',
            'https://images.unsplash.com/photo-1532298229144-0ec0c57515c7?auto=format&fit=crop&w=800&q=80' => '/images/backgrounds/bg-1532298229144-0ec0c57515c7.webp',
            'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&q=80&w=1200' => '/images/backgrounds/bg-1549399542-7e3f8b79c341.webp',
            'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&q=80&w=1200' => '/images/backgrounds/bg-1552519507-da3b142c6e3d.webp',
            'https://images.unsplash.com/photo-1594502184342-2e12f877aa73?auto=format&fit=crop&q=80&w=1200' => '/images/backgrounds/bg-1594502184342-2e12f877aa73.webp',
            'https://images.unsplash.com/photo-1590602847861-f357a9332bbc?auto=format&fit=crop&q=80&w=600' => '/images/backgrounds/bg-1590602847861-f357a9332bbc.webp',
            'https://images.unsplash.com/photo-1563720223185-11003d516935?auto=format&fit=crop&q=80&w=1600' => '/images/backgrounds/bg-1563720223185-11003d516935.webp',
            'https://images.unsplash.com/photo-1617814076367-b759c7d7e738?auto=format&fit=crop&q=80&w=1600' => '/images/backgrounds/bg-1617814076367-b759c7d7e738.webp',
            'https://images.unsplash.com/photo-1450133064473-71024230f91b?auto=format&fit=crop&q=80&w=1600' => '/images/backgrounds/bg-1450133064473-71024230f91b.webp',
            'https://images.unsplash.com/photo-1559136555-9303baea8ebd?auto=format&fit=crop&q=80&w=1920' => '/images/backgrounds/bg-1559136555-9303baea8ebd.webp',

            // Broken 404 Unsplash URLs -> official local assets
            'https://images.unsplash.com/photo-1486006920555-c77dce18193b?auto=format&fit=crop&q=80&w=1920' => '/images/home/consurmovil.webp',
            'https://images.unsplash.com/photo-1486006920555-c77dce18193b?auto=format&fit=crop&q=80&w=1200' => '/images/home/consurmovil.webp',
            'https://images.unsplash.com/photo-1550346046-d2ebaa11ba47?auto=format&fit=crop&q=80&w=1200' => '/images/backgrounds/bg-1552519507-da3b142c6e3d.webp',
        ];

        // Build replacement arrays covering both plain URLs and JSON-escaped slashes (\/)
        $search = [];
        $replace = [];
        foreach ($urlMap as $oldUrl => $localPath) {
            $search[] = $oldUrl;
            $replace[] = $localPath;

            $escapedOld = str_replace('/', '\\/', $oldUrl);
            $escapedNew = str_replace('/', '\\/', $localPath);
            $search[] = $escapedOld;
            $replace[] = $escapedNew;
        }

        $targets = [
            'settings' => ['value'],
            'brands' => ['banner_image'],
            'pages' => ['banner_image', 'content'],
            'site_sections' => ['content'],
            'podcasts' => ['cover_image'],
            'vehicles' => ['brochure_url', 'custom_html'],
            'sliders' => ['image_desktop', 'image_mobile'],
            'vehicle_images' => ['image_path'],
        ];

        foreach ($targets as $table => $columns) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $validColumns = array_values(array_filter(
                $columns,
                static fn (string $col): bool => Schema::hasColumn($table, $col)
            ));

            if ($validColumns === [] || ! Schema::hasColumn($table, 'id')) {
                continue;
            }

            $rows = DB::table($table)->select(array_merge(['id'], $validColumns))->get();

            foreach ($rows as $row) {
                $updates = [];

                foreach ($validColumns as $column) {
                    $original = $row->{$column};
                    if (! is_string($original) || $original === '') {
                        continue;
                    }

                    $updated = str_replace($search, $replace, $original);
                    if ($updated !== $original) {
                        $updates[$column] = $updated;
                    }
                }

                if ($updates !== []) {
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
        // Localization of external URLs to local project assets is intentionally non-destructive.
    }
};
