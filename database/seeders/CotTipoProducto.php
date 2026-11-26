<?php

namespace Database\Seeders;

use App\Models\Cotizaciones\TipoProducto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CotTipoProducto extends Seeder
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
                    "tipo_producto" => "Panel",
                    "orden" => 1,
                ],
                [
                    "id" => 2,
                    "tipo_producto" => "Inversor",
                    "orden" => 2,
                ],
                [
                    "id" => 3,
                    "tipo_producto" => "Servicio",
                    "orden" => 6,
                ],
                [
                    "id" => 4,
                    "tipo_producto" => "Producto",
                    "orden" => 7,
                ],
            ];

        foreach ($data as $item) {
            TipoProducto::create($item);
        }
    }
}
