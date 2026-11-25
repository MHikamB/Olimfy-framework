<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            CategorySeeder::class, // Seeder M1 dari Step 1 Ashar
            EducationLevelSeeder::class,
            CompetitionSeeder::class,
        ]);
    }
}
