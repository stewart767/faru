<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'title' => 'Terms of Service',
                'slug' => 'terms-of-service',
                'content' => '<p>Welcome to Faru Mining and Construction Company Limited. These terms outline the rules and regulations for the use of our services...</p>',
                'meta_description' => 'Terms of Service for Faru Mining.',
                'meta_keywords' => 'Terms, Rules, Regulations',
                'is_active' => true,
            ]
        ];

        foreach ($pages as $page) {
            Page::firstOrCreate(
                ['slug' => $page['slug']],
                $page
            );
        }
    }
}
