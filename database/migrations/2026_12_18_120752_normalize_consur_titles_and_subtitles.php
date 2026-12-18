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
        if (Schema::hasTable('settings') && Schema::hasColumn('settings', 'key') && Schema::hasColumn('settings', 'value')) {
            DB::table('settings')
                ->where('key', 'catalog_title')
                ->whereIn('value', ['Catálogo Digital CONSUR S.A.', 'Catálogo Digital Consur S.A.'])
                ->update(['value' => 'Catálogo Digital CONSUR']);
        }

        if (Schema::hasTable('pages') && Schema::hasColumn('pages', 'id')) {
            $contentReplacements = [
                'Servicio Técnico Oficial &bull; CONSUR S.A.' => 'Servicio Técnico Oficial &bull; CONSUR',
                'Red Oficial CONSUR S.A.' => 'Red Oficial CONSUR',
                'División Oficial Ciclismo &bull; Consur S.A.' => 'División Oficial Ciclismo &bull; CONSUR',
                'División Oficial Ciclismo &bull; CONSUR S.A.' => 'División Oficial Ciclismo &bull; CONSUR',
            ];

            $columns = array_values(array_filter(
                ['title', 'subtitle', 'content'],
                static fn (string $col): bool => Schema::hasColumn('pages', $col)
            ));

            if ($columns !== []) {
                foreach (DB::table('pages')->select(array_merge(['id'], $columns))->get() as $page) {
                    $updates = [];

                    if (isset($page->title) && is_string($page->title)) {
                        $newTitle = preg_replace('/CONSUR\s+S\.A\./iu', 'CONSUR', $page->title);
                        if (is_string($newTitle) && $newTitle !== $page->title) {
                            $updates['title'] = $newTitle;
                        }
                    }

                    if (isset($page->subtitle) && is_string($page->subtitle)) {
                        $newSubtitle = preg_replace('/CONSUR\s+S\.A\./iu', 'CONSUR', $page->subtitle);
                        if (is_string($newSubtitle) && $newSubtitle !== $page->subtitle) {
                            $updates['subtitle'] = $newSubtitle;
                        }
                    }

                    if (isset($page->content) && is_string($page->content)) {
                        $newContent = str_replace(
                            array_keys($contentReplacements),
                            array_values($contentReplacements),
                            $page->content
                        );
                        if ($newContent !== $page->content) {
                            $updates['content'] = $newContent;
                        }
                    }

                    if ($updates !== []) {
                        DB::table('pages')->where('id', $page->id)->update($updates);
                    }
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Non-destructive editorial heading cleanup.
    }
};
