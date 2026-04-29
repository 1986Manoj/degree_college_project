<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    // public function run()
    // {
    //     $this->call([

    //         //master record seeders
    //         SchoolClassSeeder::class,
    //         FeesTypeConfiguration::class,
    //         StaffConfigrationSeeder::class

    //     ]);
    // }

    public function run(): void
    {
        // Call the UserPermissionSeeder
        $this->call(UserPermissionSeeder::class);
    }

}
