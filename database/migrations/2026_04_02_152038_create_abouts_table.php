<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('abouts', function (Blueprint $table) {
            $table->id();
            
            // Hero section
            $table->string('hero_title')->nullable();
            $table->string('hero_subtitle')->nullable();
            $table->string('hero_image')->nullable();
            
            // Legacy / Overview section
            $table->string('legacy_title')->nullable();
            $table->text('legacy_content')->nullable();
            $table->string('legacy_image_1')->nullable();
            $table->string('legacy_image_2')->nullable();
            
            // Mission & Vision
            $table->string('vision_title')->nullable();
            $table->text('vision_content')->nullable();
            $table->string('mission_title')->nullable();
            $table->text('mission_content')->nullable();
            
            // Stats
            $table->integer('stats_projects')->default(0);
            $table->integer('stats_retention')->default(0);
            $table->integer('stats_countries')->default(0);
            $table->integer('stats_personnel')->default(0);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('abouts');
    }
};
