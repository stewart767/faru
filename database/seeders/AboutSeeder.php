<?php

namespace Database\Seeders;

use App\Models\About;
use Illuminate\Database\Seeder;

class AboutSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'hero_title' => 'FARU MINING & CONSTRUCTION LTD',
            'hero_subtitle' => 'Building the Future with Strength and Precision',

            'legacy_title' => 'Company Overview',
            'legacy_content' => '<p>We are FARU MINING & CONSTRUCTION LTD, a company built on capability, discipline, and a relentless commitment to safe execution. We deliver world-class mining operations and end-to-end construction solutions—from project planning and earthworks to structured delivery—while maintaining strict quality assurance and safety compliance at every stage.</p>',

            'mission_vision_heading' => 'Mission & Vision',
            'mission_title' => 'Mission',
            'mission_content' => 'Deliver high-quality mining and construction solutions',
            'vision_title' => 'Vision',
            'vision_content' => 'Become a leading company in Africa in mining & infrastructure',

            'company_overview_heading' => 'Company Overview',
            'core_values_heading' => 'Core Values',
            'services_heading' => 'Services Highlight',
            'why_choose_us_heading' => 'Why Choose Us',

            'core_values' => [
                ['title' => 'Integrity', 'icon' => 'fa-solid fa-handshake'],
                ['title' => 'Safety', 'icon' => 'fa-solid fa-shield-halved'],
                ['title' => 'Innovation', 'icon' => 'fa-solid fa-microchip'],
                ['title' => 'Excellence', 'icon' => 'fa-solid fa-trophy'],
            ],

            'services' => [
                ['title' => 'Mining Services'],
                ['title' => 'Construction Services'],
                ['title' => 'Equipment Supply'],
                ['title' => 'Project Management'],
            ],

            'why_choose_us' => [
                'Experienced team',
                'Modern equipment',
                'Reliable delivery',
                'Safety compliance',
            ],

            'cta_heading' => 'Work With Us',
            'cta_button_text' => 'Contact Us',

            'show_hero' => true,
            'show_company_overview' => true,
            'show_mission_vision' => true,
            'show_core_values' => true,
            'show_services' => true,
            'show_why_choose_us' => true,
            'show_cta' => true,
        ];

        About::query()->firstOrCreate([], $defaults);
    }
}

