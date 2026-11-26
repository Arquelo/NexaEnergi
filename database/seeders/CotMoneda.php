<?php

namespace Database\Seeders;

use App\Models\Cotizaciones\Moneda;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CotMoneda extends Seeder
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
                    "moneda" => "MXN",
                ],
                [
                    "id" => 2,
                    "moneda" => "USD",
                ],
            ];

        foreach ($data as $item) {
            Moneda::create($item);
        }
    }
}
