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
                'image' => 'https://res.cloudinary.com/islzolav/image/upload/v1795639583/mrsffaotzloujlamd7ka.jpg'
            ],
            [
                'make' => 'Hyundai',
                'model' => 'Atos',
                'year' => 1998,
                'color' => 'Vermelho',
                'license_plate' => '70LL25',
                'price_per_day' => 45.00,
                'vclass_id' => 2,
                'image' => 'https://res.cloudinary.com/islzolav/image/upload/v1795639156/iu8j1d9cjz0co6s2sc7h.jpg'
            ],
        ]);
    }
}
