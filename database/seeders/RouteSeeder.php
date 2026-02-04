<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Route;

class RouteSeeder extends Seeder
{
    public function run()
    {
        Route::insert([
            ['adresse' => 'Casa → Marrakech', 'description' => 'Trajet direct'],
            ['adresse' => 'Casa → Rabat → Marrakech', 'description' => 'Avec escale'],
        ]);
    }
}

