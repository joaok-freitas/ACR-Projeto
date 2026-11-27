<?php

namespace Database\Seeders;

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
        $now = now();
        $defaultPassword = Hash::make('password');

        DB::table('users')->insert([
            [
                'name' => 'Admin',
                'email' => 'admin@rentacar.pt',
                'email_verified_at' => $now,
                'password' => Hash::make('admin'),
                'isAdmin' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'User',
                'email' => 'user@rentacar.pt',
                'email_verified_at' => $now,
                'password' => Hash::make('user'),
                'isAdmin' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'João Silva',
                'email' => 'joao.silva@example.pt',
                'email_verified_at' => $now,
                'password' => $defaultPassword,
                'isAdmin' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Maria Santos',
                'email' => 'maria.santos@example.pt',
                'email_verified_at' => $now,
                'password' => $defaultPassword,
                'isAdmin' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Pedro Ferreira',
                'email' => 'pedro.ferreira@example.pt',
                'email_verified_at' => $now,
                'password' => $defaultPassword,
                'isAdmin' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Ana Costa',
                'email' => 'ana.costa@example.pt',
                'email_verified_at' => $now,
                'password' => $defaultPassword,
                'isAdmin' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Tiago Oliveira',
                'email' => 'tiago.oliveira@example.pt',
                'email_verified_at' => $now,
                'password' => $defaultPassword,
                'isAdmin' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Sofia Martins',
                'email' => 'sofia.martins@example.pt',
                'email_verified_at' => $now,
                'password' => $defaultPassword,
                'isAdmin' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Rui Pereira',
                'email' => 'rui.pereira@example.pt',
                'email_verified_at' => $now,
                'password' => $defaultPassword,
                'isAdmin' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Inês Rodrigues',
                'email' => 'ines.rodrigues@example.pt',
                'email_verified_at' => $now,
                'password' => $defaultPassword,
                'isAdmin' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Diogo Almeida',
                'email' => 'diogo.almeida@example.pt',
                'email_verified_at' => $now,
                'password' => $defaultPassword,
                'isAdmin' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Beatriz Carvalho',
                'email' => 'beatriz.carvalho@example.pt',
                'email_verified_at' => $now,
                'password' => $defaultPassword,
                'isAdmin' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
