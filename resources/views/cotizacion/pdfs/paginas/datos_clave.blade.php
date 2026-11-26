<style>
    .datos_clave {
        width: 792px;
        position: absolute;
        top: -13;
        left: -33;
    }

    .contenido_datos_clave {
        margin-top: 485px;
    }

    .table_datos_clave {
        width: 100%;
        border-collapse: collapse;
    }

    .table_datos_clave th,
    .table_datos_clave td {
        border: 0px solid black;
        padding: 1px 0;
        text-align: left;
        vertical-align: top;
    }

    .row-spacing th,
    .row-spacing td {
        padding-top: 25px;
    }
</style>

<img src="{{ public_path('storage/imagenes_cotizaciones/datos_clave.png') }}"
     class="datos_clave">

<div class="contenido_datos_clave">
    <table class="table_datos_clave">
        <tr>
            <th width="53%">
                <h2>Retorno de Inversión</h2>
                <h2><span>{{ number_format($datos_clave['retorno_inversion_anos'], 2) ?? '0' }} años</span></h2>
            </th>
            <th width="47%">
                <h2>Cobertura</h2>
                <h2><span>{{ number_format($datos_clave['cobertura_porcentaje'], 2) ?? '0.00' }}%</span></h2>
            </th>
        </tr>
        <tr class="row-spacing">
            <th>
                <h2>Rentabilidad</h2>
                <h2><span>{{ number_format($datos_clave['rentabilidad_porcentaje'], 2) ?? '0.00' }}%</span></h2>
            </th>
            <th>
                <h2>Ahorro Anual</h2>
                <h2><span>${{ number_format($datos_clave['ahorro_anual'], 2) ?? '0.00' }}</span></h2>
            </th>
        </tr>
        <tr class="row-spacing">
            <th>
                <h2>Consumo Anual</h2>
                <h2><span>{{ number_format($datos_clave['consumo_anual'], 2) ?? '' }}kWh</span></h2>
            </th>
            <th>
                <h2>Pagos Aprox. de cfe Anual</h2>
                <h2><span>${{ number_format($datos_clave['pago_cfe_anual'], 2) ?? '' }}</span></h2>
            </th>
        </tr>
        <tr class="row-spacing">
            <th>
                <h2>Producción Anual Aproximada</h2>
                <h2><span>{{ number_format($datos_clave['produccion_anual_aproximada'], 2) ?? '' }}kWh</span></h2>
            </th>
            <th>
                <h2>Pagos aprox. de cfe Mensual</h2>
                <h2><span>${{ number_format($datos_clave['pago_cfe_post_paneles'], 2) ?? '' }}</span></h2>
            </th>
        </tr>
        <tr class="row-spacing">
            <th>
                <h2>Inversión</h2>
                <h2><span>${{ number_format($datos_clave['inversion_total'], 2) ?? '' }}</span></h2>
            </th>
        </tr>
    </table>
</div>
