<style>
    .corrida_financiera_empresarial {
        width: 100px;
        position: absolute;
        top: 350px;
        left: 400px;
    }

    .corrida_financiera_grafica_empresarial {
        position: absolute;
        top: 0px;
        left: 25px;
    }

    .contenedor_corrida_financiera_grafica_empresarial {
        position: absolute;
        top: 350px;
        left: 0px;
        width: 100%;
    }

    .table_corrida_financiera_25_anios,
    .table_corrida_financiera_25_anios th,
    .table_corrida_financiera_25_anios td {
        width: 50%;
        border: 1px solid black;
        border-collapse: collapse;
    }

    .table_corrida_financiera_25_anios th,
    .table_corrida_financiera_25_anios td {
        padding: 1px;
        font-size: 10px;
    }
</style>

<div class="corrida_financiera_grafica_empresarial">
    <img src="{{ $grafica_corrida_finaciera_25_anios_path}}" width="600px">
</div>

<div class="contenedor_corrida_financiera_grafica_empresarial">
    <table class="table_corrida_financiera_25_anios">
        <thead>
        <tr>
            <th style="color: white; background-color: #001f60">Año</th>
            <th style="color: white; background-color: #001f60">Flujo de fondos</th>
            <th style="color: white; background-color: #001f60">O&M</th>
            <th style="color: white; background-color: #001f60">Ahorro Anual</th>
            <th style="color: white; background-color: #001f60">Impuesto Deducible</th>
        </tr>
        </thead>
        <tbody>
        @foreach($corrida_finaciera_25_anios as $anio)
            <tr>
                <th>{{$anio['anio'] ?? ''}}</th>
                <th>${{number_format($anio['flujo_fondos'], 2) ?? ''}}</th>
                <th>${{number_format($anio['om'], 2) ?? ''}}</th>
                <th>${{number_format($anio['ahorro_anual'], 2) ?? ''}}</th>
                <th>${{number_format($anio['impuesto_deducible'], 2) ?? ''}}</th>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>


<div class="corrida_financiera_empresarial">
    <img src="{{ public_path('storage/imagenes_cotizaciones/evaluacion_de_la_rentabilidad.png') }}" width="300px">
</div>
