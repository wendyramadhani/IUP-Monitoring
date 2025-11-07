<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RekapData;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Run seeders in order (departments first, then users)
        $this->call([
            DepartmentSeeder::class,
            UserSeeder::class,
        ]);

        // Create sample RekapData (after departments exist)
        // RekapData::factory(10)->create();
    }
}
