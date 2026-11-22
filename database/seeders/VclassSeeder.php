<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VclassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('vclasses')->insert([
            [
                'name' => 'Economy',
                'description' => 'Affordable and fuel-efficient cars for budget-conscious travelers.'
            ],
            [
                'name' => 'Luxury',
                'description' => 'High-end vehicles with premium features and comfort.'
            ],
        ]);
    }
}
