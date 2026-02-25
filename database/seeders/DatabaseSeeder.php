<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\AppSetting::create([
            'name' => 'Kreasi Tour and Travel',
            'about_us' => 'Perusahaan perjalanan terpercaya Anda.',
        ]);

        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Super Admin Kreasi',
            'email' => 'superadmin@kreasi.com',
            'password' => bcrypt('password'),
            'role' => 'superadmin',
        ]);
        
        User::factory()->create([
            'name' => 'Admin Kreasi',
            'email' => 'admin@kreasi.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Traveler User',
            'email' => 'user@kreasi.com',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);
    }
}
