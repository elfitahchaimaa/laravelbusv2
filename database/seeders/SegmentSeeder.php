<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Segment;

class SegmentSeeder extends Seeder
{
    public function run()
    {
        Segment::insert([
            [
                'tarif' => 120,
                'duree_estimee' => '03:30',
                'distance_km' => 240,
                'id_programme' => 1,
                'id_bus' => 1
            ],
            [
                'tarif' => 180,
                'duree_estimee' => '05:00',
                'distance_km' => 350,
                'id_programme' => 2,
                'id_bus' => 2
            ],
        ]);
    }
}
