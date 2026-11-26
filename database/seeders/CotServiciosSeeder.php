<?php

namespace Database\Seeders;

use App\Models\Cotizaciones\Servicio;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CotServiciosSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                "id" => 1,
                "servicio" => "Análisis de consumo y dimensionamiento personalizado",
                "descripcion" => "Sistema diseñado con base en tu historial de consumo y tus necesidades reales de energía.",
                "imagen" => null,
                "orden" => 1,
            ],
            [
                "id" => 2,
                "servicio" => "Levantamiento técnico previo a instalación",
                "descripcion" => "Validación de espacios, trayectorias eléctricas y condiciones del sitio para garantizar una instalación segura y eficiente.",
                "imagen" => null,
                "orden" => 2,
            ],
            [
                "id" => 3,
                "servicio" => "Diseño e ingeniería del sistema fotovoltaico",
                "descripcion" => "Distribución de paneles, selección de inversor y configuración del sistema a la medida de tu proyecto.",
                "imagen" => null,
                "orden" => 3,
            ],
            [
                "id" => 4,
                "servicio" => "Instalación llave en mano",
                "descripcion" => "Suministro, montaje, material eléctrico, protecciones y puesta en marcha. Tú solo disfruta los beneficios.",
                "imagen" => null,
                "orden" => 4,
            ],
            [
                "id" => 5,
                "servicio" => "Gestoría completa ante CFE",
                "descripcion" => "Elaboración, ingreso y seguimiento del trámite de interconexión hasta su conclusión.",
                "imagen" => null,
                "orden" => 5,
            ],
            [
                "id" => 6,
                "servicio" => "Configuración de monitoreo en línea",
                "descripcion" => "Aplicación instalada y configurada para que puedas consultar la generación de tu sistema en tiempo real.",
                "imagen" => null,
                "orden" => 6,
            ],
            [
                "id" => 7,
                "servicio" => "Capacitación al cliente",
                "descripcion" => "Explicación de funcionamiento, monitoreo, lectura básica de generación y recomendaciones de operación.",
                "imagen" => null,
                "orden" => 7,
            ],
            [
                "id" => 8,
                "servicio" => "Mantenimiento anual durante periodos financiados",
                "descripcion" => "Incluye limpieza de módulos, inspección visual, revisión general de conexiones y funcionamiento del sistema.",
                "imagen" => null,
                "orden" => 8,
            ],
            [
                "id" => 9,
                "servicio" => "Revisión de desempeño",
                "descripcion" => "Validación de generación y comportamiento del sistema una vez puesto en operación.",
                "imagen" => null,
                "orden" => 9,
            ],
            [
                "id" => 10,
                "servicio" => "Seguimiento del primer recibo CFE",
                "descripcion" => "Revisamos contigo el primer recibo posterior a la interconexión para validar que la generación y compensación de energía se reflejen correctamente.",
                "imagen" => null,
                "orden" => 10,
            ],
            [
                "id" => 11,
                "servicio" => "Soporte y atención postventa",
                "descripcion" => "Acompañamiento ante dudas, fallas o gestión de garantías.",
                "imagen" => null,
                "orden" => 11,
            ],
            [
                "id" => 12,
                "servicio" => "Expediente digital de tu sistema",
                "descripcion" => "Entrega de ficha técnica de equipos, garantías, diagrama del sistema, evidencia fotográfica y documentación de interconexión CFE.",
                "imagen" => null,
                "orden" => 12,
            ],
            [
                "id" => 13,
                "servicio" => "Primer mantenimiento gratis",
                "descripcion" => "Realizamos el primer mantenimiento gratuito de tu sistema para garantizar su funcionamiento óptimo.",
                "imagen" => null,
                "orden" => 13,
            ],
        ];

        foreach ($data as $item) {
            Servicio::create($item);
        }
    }
}
