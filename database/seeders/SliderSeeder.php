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
                'title' => 'Mining With Precision',
                'subtitle' => 'Modern equipment and skilled operators for dependable output.',
                'image' => null,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Infrastructure That Lasts',
                'subtitle' => 'We deliver roads, civil works, and industrial construction on time.',
                'image' => null,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Your Trusted Project Partner',
                'subtitle' => 'Safe, efficient, and quality-focused delivery across Tanzania.',
                'image' => null,
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($sliders as $slider) {
            Slider::updateOrCreate(
                ['title' => $slider['title']],
                $slider
            );
        }
    }
}
