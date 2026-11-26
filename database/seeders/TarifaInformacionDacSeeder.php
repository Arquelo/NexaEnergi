<?php

namespace Database\Seeders;

use App\Models\Cotizaciones\TarifaInformacionDac;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TarifaInformacionDacSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                "tarifa_id" => 8,
                "region" => "Central",
                "cargo_mensual" => 113.46,
                "cargo_energia" => 4.88
            ],
            [
                "tarifa_id" => 8,
                "region" => "Noroeste",
                "cargo_mensual" => 113.46,
                "cargo_energia" => 4.57
            ],
            [
                "tarifa_id" => 8,
                "region" => "Norte y Noreste",
                "cargo_mensual" => 113.46,
                "cargo_energia" => 4.45
            ],
            [
                "tarifa_id" => 8,
                "region" => "Sur y Peninsular",
                "cargo_mensual" => 113.46,
                "cargo_energia" => 4.52
            ],
            [
                "tarifa_id" => 8,
                "region" => "Baja California",
                "cargo_mensual" => 113.46,
                "cargo_energia" => 4.40
            ],
            [
                "tarifa_id" => 8,
                "region" => "Baja California Sur",
                "cargo_mensual" => 113.46,
                "cargo_energia" => 4.62
            ]
        ];

        foreach ($data as $item) {
            TarifaInformacionDac::create($item);
        }
    }
}
