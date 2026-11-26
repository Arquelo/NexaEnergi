<style>
    .table_tarifa_detalles,
    .table_tarifa_detalles th,
    .table_tarifa_detalles td {
        width: 100%;
        border: 1px solid black;
        border-collapse: collapse;
    }

    .table_tarifa_detalles th,
    .table_tarifa_detalles td {
        padding: 1px;
    }

    .table_tarifa_fuera_verano,
    .table_tarifa_fuera_verano th,
    .table_tarifa_fuera_verano td {
        width: 100%;
        border: 1px solid black;
        border-collapse: collapse;
    }

    .table_tarifa_fuera_verano th,
    .table_tarifa_fuera_verano td {
        padding: 1px;
    }

    .table_tarifa_verano,
    .table_tarifa_verano th,
    .table_tarifa_verano td {
        width: 100%;
        border: 1px solid black;
        border-collapse: collapse;
    }

    .table_tarifa_verano th,
    .table_tarifa_verano td {
        padding: 1px;
    }

    .table_informacion_dac,
    .table_informacion_dac th,
    .table_informacion_dac td {
        width: 100%;
        border: 1px solid black;
        border-collapse: collapse;
    }

    .table_informacion_dac th,
    .table_informacion_dac td {
        padding: 1px;
    }

    .table_informacion_dac_tarifa,
    .table_informacion_dac_tarifa th,
    .table_informacion_dac_tarifa td {
        width: 100%;
        border: 1px solid black;
        border-collapse: collapse;
    }

    .table_informacion_dac_tarifa th,
    .table_informacion_dac_tarifa td {
        padding: 1px;
        text-align: center
    }
</style>


<h1>Información de la tarifa</h1>
<h3>Tarifa {{ $informacion_tarifa['tarifa'] }}</h3>
<br>
@if ($informacion_tarifa['tarifaResidencialConfiguracion']['mostrar_descripcion_tarifa_domestica'])
    <p class="estilo_span">
        Es una de las siete tarifas domesticas de CFE que se aplican a todos los servicios de electricidad que tengan
        uso en
        el hogar. Los usuarios que estén dentro de esta tarifa cumplen con las siguientes características:
    </p>
    <ol>
        <li class="estilo_span">Consumos de electricidad limitados a un promedio
            de {{ $informacion_tarifa['tarifaResidencialConfiguracion']['kwh_mensuales'] ?? '' }} kwh mensuales.
        </li>
        <li class="estilo_span">
            Vivir dentro de las regiones del país que tengan una temperatura promedio en verano menor
            a {{ $informacion_tarifa['tarifaResidencialConfiguracion']['temperatura_promedio_verano'] ?? '' }} grados
            centígrados
        </li>
    </ol>
    <p class="estilo_span">
        Las cuotas que se aplican a la Tarifa {{ $informacion_tarifa['tarifa'] ?? '' }} de uso doméstico de la CFE se
        dividen
        en tres rangos de consumo de acuerdo a
        la cantidad de luz consumida:
    </p>
    <ol>
        <li class="estilo_span">Consumo básico</li>
        <li class="estilo_span">Consumo Intermedio Bajo</li>
        <li class="estilo_span">Consumo Intermedio Alto</li>
        <li class="estilo_span">Consumo excedente</li>
    </ol>
@endif

@if ($informacion_tarifa['tarifaResidencialConfiguracion']['mostrar_descripcion_tarifa_dac'])
    <p class="estilo_span">
        El objetivo que tiene la CFE al aplicar una Tarifa Doméstica de Alto Consumo es que los mexicanos
        cambien sus hábitos de consumo de energía eléctrica. Al ser una tarifa mucho más cara, se busca que los usuarios
        tengan una motivación para cuidar el uso de la luz.
        Al mantener rangos bajos de consumo de luz, los usuarios serán beneficiados por los subsidios de las tarifas
        domésticas regulares y pagarán menos en su recibo de luz.<br />*De estar dentro de la Tarifa DAC, tu recibo de
        luz
        podrá llegar a ser aproximadamente 350% más caro*
    </p>
@endif

@if ($informacion_tarifa['tarifaResidencialConfiguracion']['mostrar_detalles_generales'])
    @if ($informacion_tarifa['tarifaResidencialConfiguracion']['subsidio_general'])
        <p class="estilo_span">Ésta tarifa cuenta con un subsidio gubernamental que ya esta incluido en sus precios que
            cambian mes con
            mes.</p>
    @endif
    @if ($informacion_tarifa['tarifaResidencialConfiguracion']['subsidio_verano'])
        <p class="estilo_span">
            Existe un subsidio del gobierno para esta tarifa de luz domestica el cual cambia dependiendo de la
            cantidad de luz que se utilice.
        </p>
        <br>
        <p class="estilo_span">
            Para la temporada de verano, aplica el rango de consumo “Intermedio Alto” y aumenta el subsidio
            gubernamental. Esto por que la CFE estima que en esos meses los hogares hacen uso de sistemas de
            enfriamiento
            teniendo un consumo de electricidad mayor.
        </p>
        <br>
    @endif

    <table class="table_tarifa_detalles">
        <thead>
            <tr style="background-color: #010f4c;">
                <th style="padding: 8px; text-align: center; color: white;">Mes</th>
                <th style="padding: 8px; text-align: center; color: white;">Consumo Básico</th>
                <th style="padding: 8px; text-align: center; color: white;">Consumo Intermedio Bajo</th>
                <th style="padding: 8px; text-align: center; color: white;">Consumo Intermedio Alto</th>
                <th style="padding: 8px; text-align: center; color: white;">Consumo Excedente</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($informacion_tarifa['tarifaDetalle'] ?? [] as $detalle)
                <tr style="background-color: {{ $loop->even ? '#f3f3f3' : '#ffffff' }};">
                    <th>{{ $detalle['mes'] ?? '' }}</th>
                    <th>{{ $detalle['consumo_basico'] ?? '' }} /kWh</th>
                    <th>{{ $detalle['consumo_intermedio_bajo'] ?? '' }} /kWh</th>
                    <th>{{ $detalle['consumo_intermedio_alto'] ?? '' }} /kWh</th>
                    <th>{{ $detalle['consumo_excedente'] ?? '' }} /kWh</th>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="page-break"></div>
@endif

@if ($informacion_tarifa['tarifaResidencialConfiguracion']['mostrar_consumo_fijo_anual'])
    <p class="estilo_span">
        Los rangos de consumo de la Tarifa {{ $informacion_tarifa['tarifa'] ?? '' }} se mantienen fijos durante todos
        los
        meses del año. Para continuar
        dentro de la Tarifa {{ $informacion_tarifa['tarifa'] }} y beneficiarte del subsidio de esta tarifa domestica debes de mantener
        un
        promedio de consumo
        de {{ $informacion_tarifa['tarifaResidencialConfiguracion']['promedio_consumo_mensual'] ?? '' }} kwh mensuales
        ( {{ $informacion_tarifa['tarifaResidencialConfiguracion']['promedio_consumo_bimestral'] ?? '' }} kwh
        bimestrales)
        para no ser asignado a la Tarifa DAC (domestica de alto consumo)
    </p>
@endif

@if ($informacion_tarifa['tarifaResidencialConfiguracion']['mostrar_consumo_temporada'])
    <p class="estilo_span">
        La tarifa {{ $informacion_tarifa['tarifa'] }} tiene limites de consumo para no ser asignado a la tarifa de Alto
        Consumo (DAC) que no
        tiene apoyo del gobierno. El limite de consumo promedio para esta tarifa de luz domestica es
        de {{ $informacion_tarifa['tarifaResidencialConfiguracion']['kwh_mensuales'] ?? '' }} kwh mensuales.
        Los rangos de consumo de kwh para la tarifa {{ $informacion_tarifa['tarifa'] ?? '' }} dependen de la temporada
        del
        año, ya sea verano o fuera de
        verano.
    </p>
@endif

@if ($informacion_tarifa['tarifaResidencialConfiguracion']['mostrar_detalles_fuera_verano'])
    <br>
    <p class="estilo_span">Rangos de consumo Tarifa {{ $informacion_tarifa['tarifa'] ?? '' }} CFE - Fuera de Verano</p>
    <br>
    <table class="table_tarifa_fuera_verano">
        <thead>
            <tr>
                <th width="50%">Rangos de consumo</th>
                <th width="50%">Limite Mensual</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($informacion_tarifa['tarifaFueraVerano'] ?? [] as $fueraVerano)
                <tr>
                    <th>{{ $fueraVerano['consumo'] ?? '' }}</th>
                    <th>{{ $fueraVerano['limite'] ?? '' }}</th>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

@if ($informacion_tarifa['tarifaResidencialConfiguracion']['mostrar_detalles_verano'])
    <br>
    <p class="estilo_span">Rangos de consumo Tarifa {{ $informacion_tarifa['tarifa'] ?? '' }} CFE - Verano</p>
    <br>
    <table class="table_tarifa_verano">
        <thead>
            <tr>
                <th width="50%">Rangos de consumo</th>
                <th width="50%">Limite Mensual</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($informacion_tarifa['tarifaVerano'] ?? [] as $verano)
                <tr>
                    <th>{{ $verano['consumo'] ?? '' }}</th>
                    <th>{{ $verano['limite'] ?? '' }}</th>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

@if ($informacion_tarifa['tarifaResidencialConfiguracion']['mostrar_precios'])
    <br>
    <p>Precios Tarifa {{ $informacion_tarifa['tarifa'] ?? '' }} {{ date('y') }}</p>
    <br>
    <table class="table_informacion_dac_tarifa">
        <thead>
            <tr>
                <th>Región</th>
                <th>Cargo fijo mensual</th>
                <th>Cargo por energía consumida($/kwh)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($informacion_tarifa['tarifaInformacionDac'] ?? [] as $informacionDac)
                <tr>
                    <th>{{ $informacionDac['region'] ?? '' }}</th>
                    <th>${{ $informacionDac['cargo_mensual'] ?? '' }}</th>
                    <th>${{ $informacionDac['cargo_energia'] ?? '' }}</th>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

@if ($informacion_tarifa['tarifaResidencialConfiguracion']['mostrar_requisitos_salida_dac'])
    <br>
    <p class="estilo_span">Para salir de la Tarifa {{ $informacion_tarifa['tarifa'] ?? '' }} deberás calcular un
        promedio móvil de los
        últimos 12 meses
        registrados en tu recibo de
        luz. Debes de hacer el conteo del mes en el que te encuentras hacía atrás en el tiempo; no deberás tomar en
        cuenta
        el año calendario de enero a diciembre.
    </p>

    <div class="page-break"></div>

    <p class="estilo_span">Si este promedio es inferior a los kilowatts-hora de la siguiente tabla, automáticamente vas
        a salir de la Tarifa
        {{ $informacion_tarifa['tarifa'] ?? '' }}
        y la CFE te reclasificará a las tarifas de luz domésticas que cuentan con subsidio del gobierno.</p>

    <br>

    <table class="table_informacion_dac_tarifa">
        <thead>
            <tr>
                <th>Tarifa</th>
                <th>Límite de consumo para aplicación de tarifa {{ $informacion_tarifa['tarifa'] ?? '' }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($informacion_tarifa['tarifas_residenciales_dac'] ?? [] as $tarifa)
                <tr>
                    <th>{{ $tarifa['tarifa'] }}</th>
                    <th>{{ $tarifa['limite_consumo_dac'] }}</th>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
