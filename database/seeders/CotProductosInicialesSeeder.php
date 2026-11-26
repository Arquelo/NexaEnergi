<?php

namespace Database\Seeders;

use App\Models\Cotizaciones\ProductoInicial;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CotProductosInicialesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'id' => 1,
                'producto_id' => 14,
                'sincroniza_con_paneles' => false,
            ],
            [
                'id' => 2,
                'producto_id' => 16,
                'sincroniza_con_paneles' => false,
            ],
            [
                'id' => 3,
                'producto_id' => 15,
                'sincroniza_con_paneles' => true,
            ],
        ];

        foreach ($data as $item) {
            ProductoInicial::create($item);
        }
    }
}
