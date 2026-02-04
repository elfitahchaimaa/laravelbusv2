<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Gare;

class GareSeeder extends Seeder
{
    public function run()
    {
        Gare::insert([
            ['nom' => 'Casa Voyageurs', 'adresse' => 'Centre-ville', 'id_ville' => 1],
            ['nom' => 'Rabat Agdal', 'adresse' => 'Agdal', 'id_ville' => 2],
            ['nom' => 'Gare Marrakech', 'adresse' => 'Guéliz', 'id_ville' => 3],
        ]);
    }
}
