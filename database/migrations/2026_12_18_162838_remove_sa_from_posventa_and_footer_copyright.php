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
        // 1. En /posventa: reemplazar "En CONSUR S.A." por "En CONSUR"
        if (Schema::hasTable('pages') && Schema::hasColumn('pages', 'slug') && Schema::hasColumn('pages', 'content')) {
            $posventa = DB::table('pages')->where('slug', 'posventa')->first();
            if ($posventa && is_string($posventa->content)) {
                $updated = (string) preg_replace(
                    '/(En\s+(?:<strong[^>]*>)?CONSUR)\s+S\.A\./iu',
                    '$1',
                    $posventa->content
                );

                if ($updated !== $posventa->content) {
                    DB::table('pages')->where('id', $posventa->id)->update(['content' => $updated]);
                }
            }
        }

        // 2. En el footer: eliminar "S.A." del texto de copyright
        if (Schema::hasTable('settings') && Schema::hasColumn('settings', 'key') && Schema::hasColumn('settings', 'value')) {
            $copyright = DB::table('settings')->where('key', 'footer_copyright')->first();
            if ($copyright && is_string($copyright->value)) {
                $updatedCopyright = (string) preg_replace('/CONSUR\s+S\.A\./iu', 'CONSUR.', $copyright->value);
                $updatedCopyright = str_replace('CONSUR..', 'CONSUR.', $updatedCopyright);

                if ($updatedCopyright !== $copyright->value) {
                    DB::table('settings')->where('id', $copyright->id)->update(['value' => $updatedCopyright]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Non-destructive editorial update to /posventa and footer copyright.
    }
};
