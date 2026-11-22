<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Admin',
                'email' => 'admin@rentacar.pt',
                'password' => Hash::make('admin'),
                'isAdmin' => true,
            ],
            [
                'name' => 'User',
                'email' => 'user@rentacar.pt',
                'password' => Hash::make('user'),
                'isAdmin' => false,
            ],
        ]);
    }
}
