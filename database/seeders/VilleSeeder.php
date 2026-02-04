<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Ville;

class VilleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Ville::insert([
            ['nom_ville' => 'Casablanca'],
            ['nom_ville' => 'Rabat'],
            ['nom_ville' => 'Marrakech'],
        ]);
    }
}
