<?php

namespace Database\Seeders;

use App\Models\Cotizaciones\Tarifa;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CotTarifaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data =
            [
                [
                    "id" => 1,
                    "tarifa" => "1",
                    "costo" => 2.30,
                    "pago_bimestral" => 56,
                    "pago_anual" => 336,
                    "tipo_tarifa_id" => 1
                ],
                [
                    "id" => 2,
                    "tarifa" => "1A",
                    "costo" => 1.50,
                    "pago_bimestral" => 56,
                    "pago_anual" => 336,
                    "tipo_tarifa_id" => 1
                ],
                [
                    "id" => 3,
                    "tarifa" => "1B",
                    "costo" => 2.40,
                    "pago_bimestral" => 56,
                    "pago_anual" => 336,
                    "tipo_tarifa_id" => 1
                ],
                [
                    "id" => 4,
                    "tarifa" => "1C",
                    "costo" => 2.60,
                    "pago_bimestral" => 56,
                    "pago_anual" => 336,
                    "tipo_tarifa_id" => 1
                ],
                [
                    "id" => 5,
                    "tarifa" => "1D",
                    "costo" => 1.50,
                    "pago_bimestral" => 56,
                    "pago_anual" => 336,
                    "tipo_tarifa_id" => 1
                ],
                [
                    "id" => 6,
                    "tarifa" => "1E",
                    "costo" => 1.50,
                    "pago_bimestral" => 56,
                    "pago_anual" => 336,
                    "tipo_tarifa_id" => 1
                ],
                [
                    "id" => 7,
                    "tarifa" => "1F",
                    "costo" => 1.50,
                    "pago_bimestral" => 56,
                    "pago_anual" => 336,
                    "tipo_tarifa_id" => 1
                ],
                [
                    "id" => 8,
                    "tarifa" => "DAC",
                    "costo" => 6.30,
                    "pago_bimestral" => 56,
                    "pago_anual" => 336,
                    "tipo_tarifa_id" => 1,
                    "aplica_informacion_dac" => 1
                ],
                [
                    "id" => 9,
                    "tarifa" => "PDBT",
                    "costo" => 3.71,
                    "pago_bimestral" => 115,
                    "pago_anual" => 690,
                    "tipo_tarifa_id" => 2
                ],
                [
                    "id" => 10,
                    "tarifa" => "GDMTO",
                    "costo" => 2.50,
                    "pago_bimestral" => 1210,
                    "pago_anual" => 7260,
                    "tipo_tarifa_id" => 2
                ],
                [
                    "id" => 11,
                    "tarifa" => "GDMTH",
                    "costo" => 2.50,
                    "pago_bimestral" => 1210,
                    "pago_anual" => 7260,
                    "tipo_tarifa_id" => 2
                ],
                [
                    "id" => 12,
                    "tarifa" => "GDBT",
                    "costo" => 3.71,
                    "pago_bimestral" => 115,
                    "pago_anual" => 690,
                    "tipo_tarifa_id" => 2
                ]
            ];

        foreach ($data as $item) {
            Tarifa::create($item);
        }
    }
}
