<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            ['title' => 'Alpha Gold Mine Expansion', 'description' => 'Massive operational expansion including deep shaft drilling, heavy machinery logistics, and structural reinforcement of the central processing facility.', 'location' => 'Nevada, USA', 'date_completed' => '2024-01-10', 'image' => 'https://images.unsplash.com/photo-1508450859948-4e04fabaa4ea?q=80&w=2000&auto=format&fit=crop'],
            ['title' => 'Nexus Highway Bridge', 'description' => 'Complete end-to-end design and civil engineering of a 2-mile suspension bridge designed to support 100-ton industrial transport vehicles easily.', 'location' => 'Ontario, Canada', 'date_completed' => '2023-08-15', 'image' => 'https://images.unsplash.com/photo-1590486803833-1c5dc8ddd4c8?q=80&w=2000&auto=format&fit=crop'],
            ['title' => 'Central Ore Processing Plant', 'description' => 'Earthworks, grading, and structural assembly of a state-of-the-art iron ore processing factory processing over 10,000 tons of material daily.', 'location' => 'Perth, Australia', 'date_completed' => '2022-11-20', 'image' => 'https://images.unsplash.com/photo-1533422902776-5bc31215bb4b?q=80&w=2000&auto=format&fit=crop']
        ];
        
        foreach($projects as $p) { Project::create($p); }
    }
}
