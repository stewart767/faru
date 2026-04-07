<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Mwanza Quarry Expansion',
                'description' => 'Expansion of quarry extraction zones and support infrastructure for higher output.',
                'location' => 'Mwanza, Tanzania',
                'image' => null,
            ],
            [
                'title' => 'Dodoma Access Road Upgrade',
                'description' => 'Construction and rehabilitation of key access roads for industrial transport.',
                'location' => 'Dodoma, Tanzania',
                'image' => null,
            ],
            [
                'title' => 'Geita Site Earthworks',
                'description' => 'Comprehensive earthworks including grading, drainage, and site stabilization.',
                'location' => 'Geita, Tanzania',
                'image' => null,
            ],
            [
                'title' => 'Morogoro Plant Yard Development',
                'description' => 'Development of heavy equipment staging and maintenance yard facilities.',
                'location' => 'Morogoro, Tanzania',
                'image' => null,
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(
                ['title' => $project['title']],
                $project
            );
        }
    }
}
