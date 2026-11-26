<?php

namespace Database\Seeders;

use App\Models\Cotizaciones\TipoRecibo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CotTipoReciboSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                "id" => 1,
                "tipo_recibo" => "Mensual",
            ],
            [
                "id" => 2,
                "tipo_recibo" => "Bimestral",
            ]
        ];

        foreach ($data as $item) {
            TipoRecibo::create($item);
        }
    }
}
