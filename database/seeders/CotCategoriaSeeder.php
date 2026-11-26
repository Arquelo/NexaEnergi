<?php

namespace Database\Seeders;

use App\Models\Cotizaciones\Categoria;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CotCategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                "id" => 1,
                "categoria" => "Panel",
                "tipo_producto_id" => 1,
            ],
            [
                "id" => 2,
                "categoria" => "Calentador",
                "tipo_producto_id" => 4,
            ],
            [
                "id" => 3,
                "categoria" => "Estufa",
                "tipo_producto_id" => 4,
            ],
            [
                "id" => 4,
                "categoria" => "Minisplit",
                "tipo_producto_id" => 4,
            ],
            [
                "id" => 5,
                "categoria" => "Inversor",
                "tipo_producto_id" => 2,
            ],
            [
                "id" => 6,
                "categoria" => "Servicio",
                "tipo_producto_id" => 3,
            ],
            [
                "id" => 7,
                "categoria" => "Parillas",
                "tipo_producto_id" => 4,
            ],
        ];

        foreach ($data as $value) {
            Categoria::create($value);
        }
    }
}
