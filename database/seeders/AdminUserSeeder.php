<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['username' => 'faru mining'],
            [
                'name' => 'Faru Admin',
                'email' => 'admin@farumining.com',
                'password' => Hash::make('faru@2026')
            ]
        );
    }
}

