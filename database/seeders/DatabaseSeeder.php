<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            CitySeeder::class,
            PropertyTypeSeeder::class,
            UserSeeder::class,
            PropertySeeder::class,
        ]);
    }
}
