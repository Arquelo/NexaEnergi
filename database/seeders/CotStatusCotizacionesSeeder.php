<?php

namespace Database\Seeders;

use App\Models\Cotizaciones\StatusCotizacion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CotStatusCotizacionesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data =
            [
                [
                    'id' => 1,
                    'status' => 'pendiente'
                ],
                [
                    'id' => 2,
                    'status' => 'finalizado'
                ],
                [
                    'id' => 3,
                    'status' => 'cancelado'
                ],
            ];

        foreach ($data as $item) {
            StatusCotizacion::create($item);
        }
    }
}
