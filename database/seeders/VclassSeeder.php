<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VclassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        DB::table('vclasses')->insert([
            [
                'name' => 'Económico',
                'description' => 'Carros económicos e eficientes no consumo de combustível para viagens com orçamento reduzido.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Luxo',
                'description' => 'Veículos topo de gama com equipamento premium e máximo conforto.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Compacto',
                'description' => 'Citadinos e compactos ágeis, ideais para condução urbana e escapadinhas de fim de semana.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'SUV',
                'description' => 'Veículos utilitários desportivos espaçosos, concebidos para conforto e versatilidade.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Berlina',
                'description' => 'Berlinas elegantes de quatro portas, adequadas para viagens de negócios e autoestrada.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Elétrico',
                'description' => 'Veículos 100% elétricos sem emissões, com condução silenciosa e moderna.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Desportivo',
                'description' => 'Coupés e roadsters focados no desempenho para entusiastas da condução.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Monovolume',
                'description' => 'Carrinhas e monovolumes espaçosos para famílias e viagens em grupo.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
