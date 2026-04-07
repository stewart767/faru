<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@faru.co.tz'],
            [
                'name' => 'Faru Admin',
                'password' => Hash::make('password123'),
            ]
        );

        SiteSetting::firstOrCreate([], [
            'site_name' => 'Faru Mining & Construction',
            'about_title' => "Driving Tanzania's Future Through Industrial Excellence",
            'about_description' => 'Founded in Tanzania, Faru Mining & Construction has grown through disciplined execution and high-performance project delivery.',
            'mission' => 'Deliver world-class industrial and construction solutions that create long-term value.',
            'vision' => "Be East Africa's most trusted partner for mining and infrastructure development.",
            'footer_description' => 'A premium industrial partner delivering reliable mining, infrastructure, and engineering solutions.',
            'footer_email' => 'info@faru.co.tz',
            'footer_phone' => '+255 700 000 000',
            'footer_address' => 'Dar es Salaam, Tanzania',
            'copyright_text' => 'Copyright ' . date('Y') . ' Faru Mining & Construction. All rights reserved.',
            'contact_email' => 'info@faru.co.tz',
            'contact_phone' => '+255 700 000 000',
            'contact_address' => 'Dar es Salaam, Tanzania',
            'google_map_iframe' => 'https://maps.google.com/maps?q=Dar%20es%20Salaam&t=&z=13&ie=UTF8&iwloc=&output=embed',
        ]);

        $this->call([
            ServiceSeeder::class,
            ProjectSeeder::class,
            SliderSeeder::class,
        ]);
    }
}
