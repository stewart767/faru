<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['title' => 'Mining Operations', 'description' => 'Full-cycle mineral extraction, shaft sinking, and surface mining utilizing high-efficiency equipment tailored for extreme environments.', 'icon' => '<i class="fa-solid fa-cubes"></i>', 'status' => true],
            ['title' => 'Equipment Supply', 'description' => 'Expert procurement and leasing of heavy yellow machinery, massive bulldozers, industrial excavators, and mechanical support fleets.', 'icon' => '<i class="fa-solid fa-truck-monster"></i>', 'status' => true],
            ['title' => 'Civil Construction', 'description' => 'Mastering complex infrastructures: from deep foundations to reinforced commercial high-rises, we deliver structural engineering excellence.', 'icon' => '<i class="fa-solid fa-building"></i>', 'status' => true],
            ['title' => 'Road Construction', 'description' => 'Designing and constructing durable highway systems, expansive bridge networks, and heavy-duty industrial access roads built to withstand extreme loads.', 'icon' => '<i class="fa-solid fa-road"></i>', 'status' => true],
            ['title' => 'Earthworks & Excavation', 'description' => 'Precision grading, massive trenching operations, leveling, and reliable site preparation utilizing advanced topographic technologies.', 'icon' => '<i class="fa-solid fa-mountain-city"></i>', 'status' => true],
            ['title' => 'Logistics & Transport', 'description' => 'Seamless, secure, and rapid deployment of heavy mining materials, raw resources, and massive construction apparatus across challenging terrains.', 'icon' => '<i class="fa-solid fa-truck-fast"></i>', 'status' => true],
        ];
        
        foreach($services as $s) { Service::create($s); }
    }
}
