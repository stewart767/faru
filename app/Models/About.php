<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    use HasFactory;

    protected $fillable = [
        'hero_title',
        'hero_subtitle',
        'hero_image',
        'legacy_title',
        'legacy_content',
        'legacy_image_1',
        'legacy_image_2',
        'vision_title',
        'vision_content',
        'mission_title',
        'mission_content',
        'stats_projects',
        'stats_retention',
        'stats_countries',
        'stats_personnel',

        // Dynamic (About Page management)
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
    ];

    protected $casts = [
        'core_values' => 'array',
        'services' => 'array',
        'why_choose_us' => 'array',

        'show_hero' => 'boolean',
        'show_company_overview' => 'boolean',
        'show_mission_vision' => 'boolean',
        'show_core_values' => 'boolean',
        'show_services' => 'boolean',
        'show_why_choose_us' => 'boolean',
        'show_cta' => 'boolean',
    ];
}
