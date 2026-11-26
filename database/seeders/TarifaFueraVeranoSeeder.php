<?php

namespace Database\Seeders;

use App\Models\Cotizaciones\TarifaFueraVerano;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TarifaFueraVeranoSeeder extends Seeder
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
                "limite" => "De 0 a 75 kWh al mes.",
                "tarifa_id" => 1
            ],
            [
                "id" => 2,
                "consumo" => "Consumo Intermedio",
                "limite" => "De 75 a 140 kWh al mes.",
                "tarifa_id" => 1
            ],
            [
                "id" => 3,
                "consumo" => "Consumo Excedente",
                "limite" => "A partir de 176 kWh en adelante.",
                "tarifa_id" => 1
            ],
            [
                "id" => 4,
                "consumo" => "Consumo Basico",
                "limite" => "De 0 a 75 kWh al mes.",
                "tarifa_id" => 2
            ],
            [
                "id" => 5,
                "consumo" => "Consumo Intermedio",
                "limite" => "De 76 a 150 kWh al mes.",
                "tarifa_id" => 2
            ],
            [
                "id" => 6,
                "consumo" => "Consumo Excedente",
                "limite" => "A partir de 151 kWh en adelante",
                "tarifa_id" => 2
            ],
            [
                "id" => 7,
                "consumo" => "Consumo Basico",
                "limite" => "De 0 a 75 kWh al mes.",
                "tarifa_id" => 3
            ],
            [
                "id" => 8,
                "consumo" => "Consumo Intermedio",
                "limite" => "De 76 a 175 kWh al mes.",
                "tarifa_id" => 3
            ],
            [
                "id" => 9,
                "consumo" => "Consumo Excedente",
                "limite" => "A partir de 176 kWh en adelante",
                "tarifa_id" => 3
            ],
            [
                "id" => 10,
                "consumo" => "Consumo Basico",
                "limite" => "De 0 a 75 kWh al mes.",
                "tarifa_id" => 4
            ],
            [
                "id" => 11,
                "consumo" => "Consumo Intermedio",
                "limite" => "De 76 a 175 kWh al mes.",
                "tarifa_id" => 4
            ],
            [
                "id" => 12,
                "consumo" => "Consumo Excedente",
                "limite" => "A partir de 176 kWh en adelante",
                "tarifa_id" => 4
            ],
            [
                "id" => 13,
                "consumo" => "Consumo Basico",
                "limite" => "De 0 a 75 kWh al mes.",
                "tarifa_id" => 5
            ],
            [
                "id" => 14,
                "consumo" => "Consumo Intermedio",
                "limite" => "De 76 a 200 kWh al mes.",
                "tarifa_id" => 5
            ],
            [
                "id" => 15,
                "consumo" => "Consumo Excedente",
                "limite" => "A partir de 201 kWh en adelante",
                "tarifa_id" => 5
            ],
            [
                "id" => 16,
                "consumo" => "Consumo Basico",
                "limite" => "De 0 a 75 kWh al mes.",
                "tarifa_id" => 6
            ],
            [
                "id" => 17,
                "consumo" => "Consumo Intermedio",
                "limite" => "De 76 a 200 kWh al mes.",
                "tarifa_id" => 6
            ],
            [
                "id" => 18,
                "consumo" => "Consumo Excedente",
                "limite" => "A partir de 201 kWh en adelante",
                "tarifa_id" => 6
            ],
            [
                "id" => 19,
                "consumo" => "Consumo Basico",
                "limite" => "De 0 a 75 kWh al mes.",
                "tarifa_id" => 7
            ],
            [
                "id" => 20,
                "consumo" => "Consumo Intermedio",
                "limite" => "De 76 a 200 kWh al mes.",
                "tarifa_id" => 7
            ],
            [
                "id" => 21,
                "consumo" => "Consumo Excedente",
                "limite" => "A partir de 201 kWh en adelante",
                "tarifa_id" => 7
            ],
            [
                "id" => 22,
                "consumo" => "Consumo Basico",
                "limite" => "-",
                "tarifa_id" => 10
            ],
            [
                "id" => 23,
                "consumo" => "Consumo Intermedio",
                "limite" => "-",
                "tarifa_id" => 10
            ],
            [
                "id" => 24,
                "consumo" => "Consumo Excedente",
                "limite" => "-",
                "tarifa_id" => 10
            ],
            [
                "id" => 25,
                "consumo" => "Consumo Basico",
                "limite" => "-",
                "tarifa_id" => 11
            ],
            [
                "id" => 26,
                "consumo" => "Consumo Intermedio",
                "limite" => "-",
                "tarifa_id" => 11
            ],
            [
                "id" => 27,
                "consumo" => "Consumo Excedente",
                "limite" => "-",
                "tarifa_id" => 11
            ],
            [
                "id" => 28,
                "consumo" => "Consumo Básico",
                "limite" => "-",
                "tarifa_id" => 8
            ],
            [
                "id" => 29,
                "consumo" => "Consumo Intermedio",
                "limite" => "-",
                "tarifa_id" => 8
            ],
            [
                "id" => 30,
                "consumo" => "Consumo Excedente",
                "limite" => "-",
                "tarifa_id" => 8
            ],
            [
                "id" => 31,
                "consumo" => "Consumo Básico",
                "limite" => "-",
                "tarifa_id" => 9
            ],
            [
                "id" => 32,
                "consumo" => "Consumo Intermedio",
                "limite" => "-",
                "tarifa_id" => 9
            ],
            [
                "id" => 33,
                "consumo" => "Consumo Excedente",
                "limite" => "-",
                "tarifa_id" => 9
            ],
            [
                "id" => 34,
                "consumo" => "Consumo Básico",
                "limite" => "-",
                "tarifa_id" => 12
            ],
            [
                "id" => 35,
                "consumo" => "Consumo Intermedio",
                "limite" => "-",
                "tarifa_id" => 12
            ],
            [
                "id" => 36,
                "consumo" => "Consumo Excedente",
                "limite" => "-",
                "tarifa_id" => 12
            ]
        ];

        foreach ($data as $item) {
            TarifaFueraVerano::create($item);
        }
    }
}
