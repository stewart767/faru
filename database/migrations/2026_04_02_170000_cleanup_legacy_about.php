<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Remove legacy About content stored in the generic `pages` table.
        if (DB::getSchemaBuilder()->hasTable('pages')) {
            DB::table('pages')
                ->whereIn('slug', ['about-us', 'mission', 'vision'])
                ->delete();
        }

        // Update legacy slider links that pointed to /page/about-us or /page/mission.
        if (DB::getSchemaBuilder()->hasTable('sliders')) {
            DB::table('sliders')
                ->whereIn('link_url', ['/page/about-us', '/page/mission'])
                ->update(['link_url' => '/about']);
        }
    }

    public function down(): void
    {
        // Intentionally left blank.
    }
};

