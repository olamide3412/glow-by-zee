<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database for GlowByZee Aesthetics Clinic.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            StaffSeeder::class,
            CatalogSeeder::class,
            SettingsSeeder::class,
        ]);
    }
}
