<?php

namespace Database\Seeders;

use App\Models\Cotizaciones\TarifaVerano;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TarifaVeranoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                "id" => 1,
                "consumo" => "Consumo Basico",
                "limite" => "De 0 a 75 kWh al mes",
                "tarifa_id" => 1
            ],
            [
                "id" => 2,
                "consumo" => "Consumo Intermedio Bajo",
                "limite" => "De 76 a 150 kWh al mes",
                "tarifa_id" => 1
            ],
            [
                "id" => 3,
                "consumo" => "Consumo Intermedio Alto",
                "limite" => "-",
                "tarifa_id" => 1
            ],
            [
                "id" => 4,
                "consumo" => "Consumo Excedente",
                "limite" => "De 150 kWh en adelante.",
                "tarifa_id" => 1
            ],
            [
                "id" => 5,
                "consumo" => "Consumo Basico",
                "limite" => "-",
                "tarifa_id" => 2
            ],
            [
                "id" => 6,
                "consumo" => "Consumo Intermedio Bajo",
                "limite" => "-",
                "tarifa_id" => 2
            ],
            [
                "id" => 7,
                "consumo" => "Consumo Intermedio Alto",
                "limite" => "-",
                "tarifa_id" => 2
            ],
            [
                "id" => 8,
                "consumo" => "Consumo Excedente",
                "limite" => "-",
                "tarifa_id" => 2
            ],
            [
                "id" => 9,
                "consumo" => "Consumo Basico",
                "limite" => "-",
                "tarifa_id" => 3
            ],
            [
                "id" => 10,
                "consumo" => "Consumo Intermedio Bajo",
                "limite" => "-",
                "tarifa_id" => 3
            ],
            [
                "id" => 11,
                "consumo" => "Consumo Intermedio Alto",
                "limite" => "-",
                "tarifa_id" => 3
            ],
            [
                "id" => 12,
                "consumo" => "Consumo Excedente",
                "limite" => "-",
                "tarifa_id" => 3
            ],
            [
                "id" => 13,
                "consumo" => "Consumo Basico",
                "limite" => " De 0 a 150 kWh al mes",
                "tarifa_id" => 4
            ],
            [
                "id" => 14,
                "consumo" => "Consumo Intermedio Bajo",
                "limite" => "De 151 a 300 kWh al mes",
                "tarifa_id" => 4
            ],
            [
                "id" => 15,
                "consumo" => "Consumo Intermedio Alto",
                "limite" => "De 301 a 450 kWh al mes",
                "tarifa_id" => 4
            ],
            [
                "id" => 16,
                "consumo" => "Consumo Excedente",
                "limite" => "De 451 kWh en adelante",
                "tarifa_id" => 4
            ],
            [
                "id" => 17,
                "consumo" => "Consumo Basico",
                "limite" => "-",
                "tarifa_id" => 5
            ],
            [
                "id" => 18,
                "consumo" => "Consumo Intermedio Bajo",
                "limite" => "-",
                "tarifa_id" => 5
            ],
            [
                "id" => 19,
                "consumo" => "Consumo Intermedio Alto",
                "limite" => "-",
                "tarifa_id" => 5
            ],
            [
                "id" => 20,
                "consumo" => "Consumo Excedente",
                "limite" => "-",
                "tarifa_id" => 5
            ],
            [
                "id" => 21,
                "consumo" => "Consumo Basico",
                "limite" => "-",
                "tarifa_id" => 6
            ],
            [
                "id" => 22,
                "consumo" => "Consumo Intermedio Bajo",
                "limite" => "-",
                "tarifa_id" => 6
            ],
            [
                "id" => 23,
                "consumo" => "Consumo Intermedio Alto",
                "limite" => "-",
                "tarifa_id" => 6
            ],
            [
                "id" => 24,
                "consumo" => "Consumo Excedente",
                "limite" => "-",
                "tarifa_id" => 6
            ],
            [
                "id" => 25,
                "consumo" => "Consumo Basico",
                "limite" => "-",
                "tarifa_id" => 7
            ],
            [
                "id" => 26,
                "consumo" => "Consumo Intermedio Bajo",
                "limite" => "-",
                "tarifa_id" => 7
            ],
            [
                "id" => 27,
                "consumo" => "Consumo Intermedio Alto",
                "limite" => "-",
                "tarifa_id" => 7
            ],
            [
                "id" => 28,
                "consumo" => "Consumo Excedente",
                "limite" => "-",
                "tarifa_id" => 7
            ],
            [
                "id" => 29,
                "consumo" => "Consumo Básico",
                "limite" => "-",
                "tarifa_id" => 8
            ],
            [
                "id" => 30,
                "consumo" => "Consumo Intermedio Bajo",
                "limite" => "-",
                "tarifa_id" => 8
            ],
            [
                "id" => 31,
                "consumo" => "Consumo Intermedio Alto",
                "limite" => "-",
                "tarifa_id" => 8
            ],
            [
                "id" => 32,
                "consumo" => "Consumo Excedente",
                "limite" => "-",
                "tarifa_id" => 8
            ],
            [
                "id" => 33,
                "consumo" => "Consumo Básico",
                "limite" => "-",
                "tarifa_id" => 9
            ],
            [
                "id" => 34,
                "consumo" => "Consumo Intermedio Bajo",
                "limite" => "-",
                "tarifa_id" => 9
            ],
            [
                "id" => 35,
                "consumo" => "Consumo Intermedio Alto",
                "limite" => "-",
                "tarifa_id" => 9
            ],
            [
                "id" => 36,
                "consumo" => "Consumo Excedente",
                "limite" => "-",
                "tarifa_id" => 9
            ],
            [
                "id" => 37,
                "consumo" => "Consumo Básico",
                "limite" => "-",
                "tarifa_id" => 10
            ],
            [
                "id" => 38,
                "consumo" => "Consumo Intermedio Bajo",
                "limite" => "-",
                "tarifa_id" => 10
            ],
            [
                "id" => 39,
                "consumo" => "Consumo Intermedio Alto",
                "limite" => "-",
                "tarifa_id" => 10
            ],
            [
                "id" => 40,
                "consumo" => "Consumo Excedente",
                "limite" => "-",
                "tarifa_id" => 10
            ],
            [
                "id" => 41,
                "consumo" => "Consumo Básico",
                "limite" => "-",
                "tarifa_id" => 11
            ],
            [
                "id" => 42,
                "consumo" => "Consumo Intermedio Bajo",
                "limite" => "-",
                "tarifa_id" => 11
            ],
            [
                "id" => 43,
                "consumo" => "Consumo Intermedio Alto",
                "limite" => "-",
                "tarifa_id" => 11
            ],
            [
                "id" => 44,
                "consumo" => "Consumo Excedente",
                "limite" => "-",
                "tarifa_id" => 11
            ],
            [
                "id" => 45,
                "consumo" => "Consumo Básico",
                "limite" => "-",
                "tarifa_id" => 12
            ],
            [
                "id" => 46,
                "consumo" => "Consumo Intermedio Bajo",
                "limite" => "-",
                "tarifa_id" => 12
            ],
            [
                "id" => 47,
                "consumo" => "Consumo Intermedio Alto",
                "limite" => "-",
                "tarifa_id" => 12
            ],
            [
                "id" => 48,
                "consumo" => "Consumo Excedente",
                "limite" => "-",
                "tarifa_id" => 12
            ]
        ];

        foreach ($data as $item) {
            TarifaVerano::create($item);
        }
    }
}
