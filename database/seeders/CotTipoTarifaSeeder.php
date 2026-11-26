<?php

namespace Database\Seeders;

use App\Models\Cotizaciones\TipoTarifa;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CotTipoTarifaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                "id" => 1,
                "tipo_tarifa" => "Personal",
            ],
            [
                "id" => 2,
                "tipo_tarifa" => "Empresarial",
            ]
        ];

        foreach ($data as $item) {
            TipoTarifa::create($item);
        }
    }
}
