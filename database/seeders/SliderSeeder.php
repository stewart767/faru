<?php

namespace Database\Seeders;

use App\Models\Slider;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
    public function run(): void
    {
        $sliders = [
            [
                'title' => 'Excellence in Mining Operations',
                'subtitle' => 'Sustainable & Efficient Extraction. Leveraging advanced technology for safe and responsible mining across rich mineral zones.',
                'link_text' => 'Discover More',
                'link_url' => '/about',
                'image' => 'placeholder.jpg',
                'is_active' => true,
                'order' => 1
            ],
            [
                'title' => 'Building The Future',
                'subtitle' => 'Robust Construction Solutions. Delivering world-class infrastructure and commercial construction projects with uncompromised quality.',
                'link_text' => 'Our Projects',
                'link_url' => '/projects',
                'image' => 'placeholder.jpg',
                'is_active' => true,
                'order' => 2
            ],
            [
                'title' => 'Safety First, Always',
                'subtitle' => 'Commitment to our Workforce. We maintain the highest safety standards in the industry to protect our most valuable asset.',
                'link_text' => 'Our Mission',
                'link_url' => '/about',
                'image' => 'placeholder.jpg',
                'is_active' => true,
                'order' => 3
            ]
        ];

        foreach ($sliders as $slider) {
            Slider::firstOrCreate(
                ['title' => $slider['title']],
                $slider
            );
        }
    }
}
