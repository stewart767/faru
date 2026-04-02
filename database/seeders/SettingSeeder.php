<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name' => 'Faru Mining & Construction',
            'contact_email' => 'info@farumining.com',
            'contact_phone' => '+1 (800) 555-FARU',
            'site_address' => '124 Industrial Ave, Mining District, NY 10001',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
