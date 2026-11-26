<?php

namespace Database\Seeders;

use App\Models\Cotizaciones\TarifaEmpresarialConfiguracion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CotTarifaEmpresarialConfiguracionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'tarifa_id' => 10,
                'descripcion_siglas' => 'Gran Demanda en Media Tensión Ordinaria',
                'limite_demanda_kw' => 100,
                'mostrar_mensaje_promocional' => false,
                'mostrar_demanda_poca_tension' => false,
                'mostrar_demanda_media_tension' => true,
                'mostrar_demanda_alta_tension' => false,
            ],
            [
                'tarifa_id' => 11,
                'descripcion_siglas' => 'Gran Demanda en Media Tensión Horaria',
                'limite_demanda_kw' => 100,
                'mostrar_mensaje_promocional' => true,
                'mostrar_demanda_poca_tension' => false,
                'mostrar_demanda_media_tension' => true,
                'mostrar_demanda_alta_tension' => false,
            ],
            [
                'tarifa_id' => 9,
                'descripcion_siglas' => 'Poca Demanda en Baja Tensión',
                'limite_demanda_kw' => 25,
                'mostrar_mensaje_promocional' => true,
                'mostrar_demanda_poca_tension' => true,
                'mostrar_demanda_media_tension' => false,
                'mostrar_demanda_alta_tension' => false,
            ],
            [
                'tarifa_id' => 12,
                'descripcion_siglas' => 'Gran Demanda en Baja Tensión',
                'limite_demanda_kw' => 25,
                'mostrar_demanda_poca_tension' => false,
                'mostrar_demanda_media_tension' => false,
                'mostrar_demanda_alta_tension' => true,
            ]
        ];

        foreach ($data as $item) {
            TarifaEmpresarialConfiguracion::create($item);
        }
    }
}
