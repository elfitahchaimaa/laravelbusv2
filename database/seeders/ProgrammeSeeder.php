<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Programme;

class ProgrammeSeeder extends Seeder
{
    public function run()
    {
        Programme::insert([
            [
                'heure_arrivee' => '14:00',
                'actif' => 'oui',
                'id_route' => 1
            ],
            [
                'heure_arrivee' => '20:00',
                'actif' => 'oui',
                'id_route' => 2
            ],
        ]);
    }
}
