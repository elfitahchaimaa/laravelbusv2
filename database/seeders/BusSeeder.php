<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Bus;

class BusSeeder extends Seeder
{
    public function run()
    {
        Bus::insert([
            ['matricule' => 'SAT-101', 'capacite' => 50, 'statut' => 'Disponible'],
            ['matricule' => 'SAT-202', 'capacite' => 40, 'statut' => 'Disponible'],
        ]);
    }
}

