<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('cars')->insert([
            [
                'make' => 'Toyota',
                'model' => 'Auris',
                'year' => 2007,
                'color' => 'Cinzento',
                'license_plate' => '43DO09',
                'price_per_day' => 50.00,
                'vclass_id' => 1,
            ],
            [
                'make' => 'Hyundai',
                'model' => 'Atos',
                'year' => 1998,
                'color' => 'Red',
                'license_plate' => '70LL25',
                'price_per_day' => 45.00,
                'vclass_id' => 2,
            ],
        ]);
    }
}
