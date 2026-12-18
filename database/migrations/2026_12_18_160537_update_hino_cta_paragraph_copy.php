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

        $page = DB::table('pages')->where('slug', 'hino')->first();
        if (! $page || ! is_string($page->content)) {
            return;
        }

        $updated = (string) preg_replace(
            '/asesores comerciales corporativos de Consur(?:\s+S\.A\.)?/iu',
            'asesores comerciales',
            $page->content
        );

        if ($updated !== $page->content) {
            DB::table('pages')->where('id', $page->id)->update(['content' => $updated]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Non-destructive copy update on /hino page.
    }
};
