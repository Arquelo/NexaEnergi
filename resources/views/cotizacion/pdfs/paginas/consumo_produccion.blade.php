<style>
    .contenedor_consumo_produccion_cabecera {
        position: relative;
        width: 100%;
        height: 280px;
    }

    .consumo_produccion {
        width: 350px;
        position: absolute;
        top: -13px;
        left: -45px;
    }

    .consumo_produccion_texto_cabecera {
        position: absolute;
        top: -13px;
        left: 330px;
        width: calc(100% - 295px);
        font-size: 18px;
        font-weight: bold;
        line-height: 1.3;
    }

    .consumo_produccion_linea_divisoria {
        position: absolute;
        top: 250px;
        left: -45px;
        width: 120%;
        border-top: 2px solid black;
    }

    .tabla_consumo_produccion {
        width: 100%;
        border-collapse: collapse;
        margin: 0 0 18px 0;
        font-size: 12px;
    }

    .tabla_consumo_produccion th,
    .tabla_consumo_produccion td {
        padding: 6px 8px;
        border: 1px solid #d0d0d0;
        text-align: center;
        vertical-align: middle;
    }

    .tabla_consumo_produccion th {
        background-color: #010f4c;
        color: #ffffff;
        font-weight: bold;
    }

    .tabla_consumo_produccion tr:nth-child(even) td {
        background-color: #f3f3f3;
    }

    .tabla_consumo_produccion td.mes {
        text-align: left;
        color: #082765;
        font-weight: bold;
    }
</style>

@if(($tipo_tarifa_id ?? 1) == 1)
    <div class="contenedor_consumo_produccion_cabecera">
        <img src="{{ public_path('storage/imagenes_cotizaciones/genere_su_propia_energia.png') }}"
             class="consumo_produccion">

        <div class="consumo_produccion_texto_cabecera">
            <h3>
                <span>
                    Se estima que el retorno de inversión promedio
                    de un sistema de paneles solares es entre 2 a 4 años
                    (dependiendo de la tarifa de CFE).
                    <br><br>
                    Los financiamientos permiten acceder a los paneles
                    solares con una baja inversión.
                </span>
            </h3>
        </div>
        <div class="consumo_produccion_linea_divisoria"></div>
    </div>
@else
    <table class="tabla_consumo_produccion">
        <thead>
            <tr>
                <th width="34%">Mes</th>
                <th width="33%">Consumo</th>
                <th width="33%">Producción</th>
            </tr>
        </thead>
        <tbody>
            @foreach(($tabla_consumo_produccion ?? []) as $fila)
                <tr>
                    <td class="mes">{{ $fila['mes'] }}</td>
                    <td>{{ number_format((float) $fila['consumo'], 2, '.', ',') }}</td>
                    <td>{{ number_format((float) $fila['produccion'], 2, '.', ',') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

<div class="contenedor_consumo_produccion">
    <br>
    <h2 class="mensaje_centrado">Consumo Vs Producción</h2>
    <br><br>
    <img src="{{ $grafica_consumo_produccion }}" width="650px">
</div>
