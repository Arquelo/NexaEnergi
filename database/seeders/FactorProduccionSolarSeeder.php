<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FactorProduccionSolarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['id' => 1, 'factor' => 'HORAS SOL', 'valor' => 5],
            ['id' => 2, 'factor' => 'EFICIENCIA', 'valor' => 0.95],
            ['id' => 3, 'factor' => 'SOBRE DIMENSIONAMIENTO', 'valor' => 1.25],
            ['id' => 4, 'factor' => 'HORAS SOL - ENERO', 'valor' => 3.84],
            ['id' => 5, 'factor' => 'HORAS SOL - FEBRERO', 'valor' => 3.62],
            ['id' => 6, 'factor' => 'HORAS SOL - MARZO', 'valor' => 3.94],
            ['id' => 7, 'factor' => 'HORAS SOL - ABRIL', 'valor' => 4.32],
            ['id' => 8, 'factor' => 'HORAS SOL - MAYO', 'valor' => 4.09],
            ['id' => 9, 'factor' => 'HORAS SOL - JUNIO', 'valor' => 4.60],
            ['id' => 10, 'factor' => 'HORAS SOL - JULIO', 'valor' => 4.43],
            ['id' => 11, 'factor' => 'HORAS SOL - AGOSTO', 'valor' => 4.39],
            ['id' => 12, 'factor' => 'HORAS SOL - SEPTIEMBRE', 'valor' => 4.53],
            ['id' => 13, 'factor' => 'HORAS SOL - OCTUBRE', 'valor' => 3.14],
            ['id' => 14, 'factor' => 'HORAS SOL - NOVIEMBRE', 'valor' => 2.84],
            ['id' => 15, 'factor' => 'HORAS SOL - DICIEMBRE', 'valor' => 2.78],
        ];

        foreach ($data as $item) {
            \App\Models\Cotizaciones\FactorProduccionSolar::create($item);
        }
    }
}
