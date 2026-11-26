<style>
    .contenedor_fecha_vigencia {
        position: absolute;
        top: -75px;
        left: 60px;
        right: 0;
        line-height: 1.2;
        padding: 10px 0;
    }

    .contenedor_estatico_terminos_condiciones {
        position: absolute;
        bottom: 20px;
        left: 0;
        right: 0;
        line-height: 1.2;
        padding: 10px 0;
    }

    .lista_compacta_terminos_condiciones li {
        margin: 0;
        padding: -10px;
        line-height: 1.1;
        font-size: 7px;
        padding-left: 12px;
        color: black;
        text-indent: -12px;
        padding-left: 16px;
    }

    .lista_compacta_terminos_condiciones h3,
    .lista_compacta_terminos_condiciones h3 span {
        font-size: 10px;
        line-height: 1.1;
        margin-bottom: 4px !important;
    }
</style>

<div class="contenedor_fecha_vigencia">
    <h3><span>VIGENCIA AL {{ $datos_generales['fecha_final'] ?? '' }}</span></h3>
</div>

<h1>Propuesta de Proyecto</h1>

<br>

<table width="100%" style="border-collapse: collapse; font-size: 14px;">
    <thead>
        <tr style="background-color: #010f4c;">
            <th style="padding: 8px; text-align: left; color: white;" width="80%">Concepto</th>
            <th style="padding: 8px; text-align: center; color: white;" width="10%">Cantidad</th>
            <th style="padding: 8px; text-align: center; color: white;" width="10%">Precio</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($propuesta_cotizacion as $producto)
        <tr style="background-color: {{ $loop->even ? '#f3f3f3' : '#ffffff' }};">
            <td style="padding: 6px;">{{ $producto['productos']['producto'] }}</td>
            <td style="padding: 6px; text-align: center;">{{ $producto['cantidad'] ?? '' }}</td>
            <td style="padding: 6px; text-align: center;">
                ${{ number_format($producto['cantidad'] * $producto['precio_unitario'], 2, '.', ',') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>


<br>

<table width="50%" style="border-collapse: collapse; font-size: 14px; margin-left: auto;">
    <thead>
        <tr style="background-color: #010f4c;">
            <th colspan="2" style="padding: 8px; text-align: center; color: white;">
                Totales
            </th>
        </tr>
    </thead>
    <tbody>
        @if (!empty($datos_generales['descuento']))
        <tr>
            <td>
                <h3>Ahorras:</h3>
            </td>
            <td style="text-align: left;">
                <h3>${{ number_format($totales['ahorro'], 2) }}</h3>
            </td>
        </tr>
        @endif
        <tr>
            <td>
                <h3>Subtotal:</h3>
            </td>
            <td style="text-align: left;">
                <h3>${{ number_format($totales['subtotal'], 2) }}</h3>
            </td>
        </tr>
        <tr>
            <td>
                <h3>Iva(16%):</h3>
            </td>
            <td style="text-align: left;">
                <h3>${{ number_format($totales['iva'], 2) }}</h3>
            </td>
        </tr>
        <tr>
            <td>
                <h3>Total:</h3>
            </td>
            <td style="text-align: left;">
                <h3>${{ number_format($totales['total'], 2) }}</h3>
            </td>
        </tr>
    </tbody>
</table>

<div class="contenedor_estatico_terminos_condiciones">
    <h3>Términos y Condiciones</h3>
    <ul class="lista_compacta_terminos_condiciones">
        <h3>1.Vigencia: <span>Cotización válida por 15 días naturales. Precios sujetos a disponibilidad de equipos, materiales y variaciones de mercado. </span></h3>
        <h3>2.Confirmación: <span>El proyecto se considera confirmado una vez recibido el anticipo acordado, a partir del cual se programa suministro e instalación. </span></h3>
        <h3>3.Alcance: <span>La cotización incluye únicamente los equipos, materiales y trabajos indicados. Cualquier adecuación o trabajo adicional será previamente informado y cotizado. </span></h3>
        <h3>4.Levantamiento técnico: <span>Los precios y alcances están sujetos a validación en sitio. Condiciones eléctricas, estructurales o de instalación no identificadas previamente podrán generar costos adicionales, previa autorización del cliente. </span></h3>
        <h3>5.CFE: <span>Cuando se incluya gestoría, all electric realizará y dará seguimiento al trámite. Los tiempos de respuesta, inspección y cambio de medidor dependen exclusivamente de CFE. </span></h3>
        <h3>6.Generación y ahorro: <span>Los valores presentados son estimaciones y pueden variar por clima, sombras, suciedad, hábitos de consumo, tarifas eléctricas y condiciones de operación.</span></h3>
        <h3>7.Garantías: <span>Los equipos cuentan con las garantías de sus respectivos fabricantes. ALL ELECTRIC garantiza los trabajos de instalación realizados por su personal conforme a las condiciones del proyecto.</span></h3>
        <h3>8.Aceptación: <span>El pago del anticipo implica la aceptación de la cotización, sus alcances y los presentes términos y condiciones.</span></h3>
    </ul>
</div>