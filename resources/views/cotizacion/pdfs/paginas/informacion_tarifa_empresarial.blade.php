<style>
    .mensaje_centrado {
        text-align: center;
        width: 100%;
        font-size: 30px;
        margin-top: 250px;
    }
</style>
<h1>Información de la tarifa</h1>
<h2>Tarifa {{ $informacion_tarifa['tarifa'] }}</h2>
<br>

<h3 class="estilo_span">
    Actualmente se encuentra en la Tarifa {{ $informacion_tarifa['tarifa'] }}, donde el costo por kWh consumido es de
    ${{number_format($informacion_tarifa['costo'],2)}} MXN en promedio.
    Las siglas de esta tarifa se refieren a
    “{{ $informacion_tarifa['tarifaEmpresarialConfigurcion']['descripcion_siglas'] }}".
    Ésta tarifa se aplica a
    @if($informacion_tarifa['tarifaEmpresarialConfigurcion']['mostrar_demanda_poca_tension'])
        (${{number_format($informacion_tarifa['costo'],2)}}).]
        todos los servicios que destinen la energía en baja tensión a cualquier uso, con demanda de menos
        de {{ $informacion_tarifa['tarifaEmpresarialConfigurcion']['limite_demanda_kw'] }} kW por
        hora. Si eres un pequeño o mediano negocio muy seguramente te encuentres en esta tarifa. Es importante cubrir tu
        consumo de energía en su totalidad debido a que los excedentes de consumo se cobran en el promedio por kWh de la
        tarifa
        (${{number_format($informacion_tarifa['costo'],2)}}).
    @endif
    @if($informacion_tarifa['tarifaEmpresarialConfigurcion']['mostrar_demanda_media_tension'])
        los servicios que destinen la energía a cualquier uso suministrado en media tensión que consuma por
        debajo de los {{ $informacion_tarifa['tarifaEmpresarialConfigurcion']['limite_demanda_kw'] }} kW por hora.  A pesar de que el costo por
        kWh sea constante y no tan alto a comparación de otras tarifas,
        se recomienda cubrir en su totalidad el consumo de energía. Es importante mencionar que para esta tarifa se
        requiere de un
        servicio de verificación y dictamen para asegurar a CFE y a empresas reguladoras y auditoras que se está
        realizando un trabajo
        correcto en temas de protección y seguridad para los vecinos de la red.
    @endif
    @if($informacion_tarifa['tarifaEmpresarialConfigurcion']['mostrar_demanda_alta_tension'])
        todos los
        servicios que destinen la energía en baja tensión a cualquier uso, con demanda de más
        de {{ $informacion_tarifa['tarifaEmpresarialConfigurcion']['limite_demanda_kw'] }} kW por hora. Si eres un
        pequeño o mediano negocio muy seguramente te encuentres en esta tarifa. Es importante cubrir tu consumo de
        energía en
        su totalidad debido a que los excedentes de consumo se cobran en el promedio por kWh de la tarifa
        (${{number_format($informacion_tarifa['costo'],2)}} MXN).
    @endif
</h3>

@if($informacion_tarifa['tarifaEmpresarialConfigurcion']['mostrar_mensaje_promocional'])
    <br>
    <h2 class="mensaje_centrado">¡Aprovecha la energía que puedes producir!</h2>
@endif

<br>

<img src="{{ public_path('storage/imagenes_cotizaciones/mapa.jpeg') }}" width="700px">
<p>Figura 1. Mapa de radiacion solar mundial</p>
