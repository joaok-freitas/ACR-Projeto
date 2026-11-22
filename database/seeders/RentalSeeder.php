<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RentalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('rentals')->insert([
            [
                'user_id' => 1,
                'car_id' => 1,
                'start_date' => '2023-07-01',
                'end_date' => '2023-07-05',
                'total_price' => 250.00,
            ],
            [
                'user_id' => 2,
                'car_id' => 2,
                'start_date' => '2023-08-10',
                'end_date' => '2023-08-15',
                'total_price' => 225.00,
            ],
        ]);
    }
}
