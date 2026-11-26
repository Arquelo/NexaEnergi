<?php

namespace App\Services\Cotizaciones;

use Illuminate\Support\Facades\Http;

class CotizacionGraficaService
{
    public function generarConsumoProduccion(
        array $consumoMensual,
        array $produccionMensual,
        array $consumoBimestral,
        array $produccionBimestral,
        int $tipoPeriodo
    ): string {
        if ($tipoPeriodo == 1) {
            $labels = ["Ene", "Feb", "Mar", "Abr", "May", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic"];
            $consumo = $consumoMensual;
            $produccion = $produccionMensual;
            $titulo = "Consumo vs Producción (Mensual)";
        } else {
            $labels = ["Ene-Feb", "Mar-Abr", "May-Jun", "Jul-Ago", "Sep-Oct", "Nov-Dic"];
            $consumo = $consumoBimestral;
            $produccion = $produccionBimestral;
            $titulo = "Consumo vs Producción (Bimestral)";
        }

        $chartConfig = [
            "type" => "bar",
            "data" => [
                "labels" => $labels,
                "datasets" => [
                    [
                        "label" => "Consumo (kWh)",
                        "backgroundColor" => "rgba(1, 15, 76, 0.8)",
                        "borderColor" => "rgba(1, 15, 76, 0.8)",
                        "data" => $consumo
                    ],
                    [
                        "label" => "Producción (kWh)",
                        "backgroundColor" => "rgba(161, 211, 90, 0.8)",
                        "borderColor" => "rgba(161, 211, 90, 0.8)",
                        "data" => $produccion
                    ]
                ]
            ],
            "options" => [
                "legend" => ["position" => "bottom"],
                "title" => [
                    "display" => true,
                    "text" => $titulo
                ]
            ]
        ];

        $response = Http::get(config('services.quickchart.url'), [
            "c" => json_encode($chartConfig),
            "format" => "png",
            "width" => 600,
            "height" => 300,
            "version" => "3"
        ]);

        $imagePath = storage_path("app/public/grafica_consumo.png");
        file_put_contents($imagePath, $response->body());

        return $imagePath;
    }

    public function generarFlujoFondos(array $corrida): string
    {
        $labels = [];
        $valores = [];

        foreach ($corrida as $fila) {
            if ($fila['anio'] == 0) continue;
            $labels[] = $fila['anio'];
            $valores[] = $fila['flujo_fondos'];
        }

        $chartConfig = [
            "type" => "bar",
            "data" => [
                "labels" => $labels,
                "datasets" => [
                    [
                        "label" => "",
                        "backgroundColor" => "rgba(1, 15, 76, 0.8)",
                        "borderColor" => "rgba(1, 15, 76, 0.8)",
                        "borderWidth" => 1,
                        "data" => $valores
                    ]
                ]
            ],
            "options" => [
                "responsive" => true,
                "legend" => ["display" => false],
                "title" => [
                    "display" => true,
                    "text" => "EVALUACIÓN DE LA RENTABILIDAD",
                    "fontSize" => 18,
                    "fontColor" => "#010F4C",
                    "fontStyle" => "bold",
                ],
                "scales" => [
                    "yAxes" => [[
                        "ticks" => [
                            "beginAtZero" => false,
                        ]
                    ]]
                ]
            ]
        ];

        $response = Http::get(config('services.quickchart.url'), [
            "c" => json_encode($chartConfig),
            "format" => "png",
            "width" => 600,
            "height" => 300,
            "version" => "3"
        ]);

        $path = storage_path("app/public/grafica_flujo_fondos.png");
        file_put_contents($path, $response->body());

        return $path;
    }

    /**
     * Genera la gráfica de generación anual estimada (años 1–25).
     *
     * Muestra producción y degradación acumulada del SFV.
     *
     * @param array{anios: int[], degradacion: float[], produccion: float[], unidad: string} $serie
     * @return string Ruta absoluta de la imagen PNG generada.
     */
    public function generarGeneracionAnualEstimada(array $serie): string
    {
        $unidad = $serie['unidad'] ?? 'kWh';

        $chartConfig = [
            'type' => 'line',
            'data' => [
                'labels' => $serie['anios'],
                'datasets' => [
                    [
                        'label' => "Producción ({$unidad})",
                        'data' => $serie['produccion'],
                        'borderColor' => 'rgba(92, 162, 91, 1)',
                        'backgroundColor' => 'rgba(92, 162, 91, 0.15)',
                        'fill' => false,
                        'yAxisID' => 'y-prod',
                        'lineTension' => 0.2,
                    ],
                    [
                        'label' => 'Degradación SFV (%)',
                        'data' => $serie['degradacion'],
                        'borderColor' => 'rgba(1, 15, 76, 1)',
                        'backgroundColor' => 'rgba(1, 15, 76, 0.15)',
                        'fill' => false,
                        'yAxisID' => 'y-deg',
                        'lineTension' => 0.2,
                    ],
                ],
            ],
            'options' => [
                'legend' => ['position' => 'bottom'],
                'title' => [
                    'display' => true,
                    'text' => 'Generación anual estimada (25 años)',
                    'fontSize' => 14,
                    'fontColor' => '#010F4C',
                ],
                'scales' => [
                    'xAxes' => [[
                        'scaleLabel' => [
                            'display' => true,
                            'labelString' => 'Año',
                        ],
                    ]],
                    'yAxes' => [
                        [
                            'id' => 'y-prod',
                            'position' => 'left',
                            'ticks' => ['beginAtZero' => false],
                            'scaleLabel' => [
                                'display' => true,
                                'labelString' => "Producción ({$unidad})",
                            ],
                        ],
                        [
                            'id' => 'y-deg',
                            'position' => 'right',
                            'ticks' => ['beginAtZero' => true],
                            'scaleLabel' => [
                                'display' => true,
                                'labelString' => 'Degradación (%)',
                            ],
                            'gridLines' => ['drawOnChartArea' => false],
                        ],
                    ],
                ],
            ],
        ];

        $response = Http::get(config('services.quickchart.url'), [
            'c' => json_encode($chartConfig),
            'format' => 'png',
            'width' => 520,
            'height' => 320,
            'version' => '2',
        ]);

        $path = storage_path('app/public/grafica_generacion_anual.png');
        file_put_contents($path, $response->body());

        return $path;
    }
}
