<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Etape;

class EtapeSeeder extends Seeder
{
    public function run()
    {
        Etape::insert([
            // Route 1 : Casa → Marrakech
            ['adresse' => 'Casa Voyageurs', 'heure_passage' => '08:00', 'id_route' => 1, 'id_gare' => 1],
            ['adresse' => 'Gare Marrakech', 'heure_passage' => '14:00', 'id_route' => 1, 'id_gare' => 3],

            // Route 2 : Casa → Rabat → Marrakech
            ['adresse' => 'Casa Voyageurs', 'heure_passage' => '07:00', 'id_route' => 2, 'id_gare' => 1],
            ['adresse' => 'Rabat Agdal', 'heure_passage' => '09:00', 'id_route' => 2, 'id_gare' => 2],
            ['adresse' => 'Gare Marrakech', 'heure_passage' => '20:00', 'id_route' => 2, 'id_gare' => 3],
        ]);
    }
}
