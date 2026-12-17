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

        $content = str_replace(
            ['/images/pages/posventa-rav4.webp', '/images/toyota/frontservicios.png'],
            '/images/pages/rav4posventa.webp',
            $posventa->content
        );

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
