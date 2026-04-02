<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('abouts', function (Blueprint $table) {
            $table->json('core_values')->nullable();
            $table->json('services')->nullable();
            $table->json('why_choose_us')->nullable();

            // Section toggles
            $table->boolean('show_hero')->default(true);
            $table->boolean('show_company_overview')->default(true);
            $table->boolean('show_mission_vision')->default(true);
            $table->boolean('show_core_values')->default(true);
            $table->boolean('show_services')->default(true);
            $table->boolean('show_why_choose_us')->default(true);
            $table->boolean('show_cta')->default(true);

            // CTA copy
            $table->string('cta_heading')->nullable();
            $table->string('cta_button_text')->nullable();

            // Section headings (rendered dynamically on the frontend)
            $table->string('company_overview_heading')->nullable();
            $table->string('mission_vision_heading')->nullable();
            $table->string('core_values_heading')->nullable();
            $table->string('services_heading')->nullable();
            $table->string('why_choose_us_heading')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('abouts', function (Blueprint $table) {
            $table->dropColumn([
                'core_values',
                'services',
                'why_choose_us',
                'show_hero',
                'show_company_overview',
                'show_mission_vision',
                'show_core_values',
                'show_services',
                'show_why_choose_us',
                'show_cta',
                'cta_heading',
                'cta_button_text',
                'company_overview_heading',
                'mission_vision_heading',
                'core_values_heading',
                'services_heading',
                'why_choose_us_heading',
            ]);
        });
    }
};

