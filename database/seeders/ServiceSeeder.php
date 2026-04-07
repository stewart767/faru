<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title' => 'Open Pit Mining',
                'description' => 'Efficient open pit mining operations with modern equipment and trained personnel.',
                'icon' => 'pickaxe',
                'image' => null,
            ],
            [
                'title' => 'Civil Construction',
                'description' => 'Roads, drainage systems, and site development for industrial and public projects.',
                'icon' => 'building',
                'image' => null,
            ],
            [
                'title' => 'Earthworks & Excavation',
                'description' => 'Bulk excavation, grading, and land preparation delivered with strict safety standards.',
                'icon' => 'truck',
                'image' => null,
            ],
            [
                'title' => 'Plant Hire',
                'description' => 'Reliable heavy equipment rental with operators for mining and infrastructure projects.',
                'icon' => 'crane',
                'image' => null,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['title' => $service['title']],
                $service
            );
        }
    }
}
