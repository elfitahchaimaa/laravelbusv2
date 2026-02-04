<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
public function run()
{
    $this->call([
        VilleSeeder::class,
        GareSeeder::class,
        RouteSeeder::class,
        BusSeeder::class,
        ProgrammeSeeder::class,
        SegmentSeeder::class,
        EtapeSeeder::class,
    ]);
}

}
