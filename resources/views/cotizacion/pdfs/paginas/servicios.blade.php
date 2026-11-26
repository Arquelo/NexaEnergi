<style>
    .contenedor_imagen_centrada {
        width: 100%;
        border-collapse: collapse;
        margin: 0 0 14px 0;
    }

    .contenedor_imagen_centrada.pie {
        margin: 16px 0 0 0;
    }

    .contenedor_imagen_centrada td {
        text-align: center;
        vertical-align: middle;
        padding: 0;
    }

    .encabezado_servicios,
    .pie_servicios {
        width: 82%;
    }

    .tabla_servicios {
        width: 82%;
        border-collapse: collapse;
        margin: 0 auto;
        padding: 0;
    }

    .tabla_servicios tr {
        page-break-inside: avoid;
    }

    .tabla_servicios td {
        vertical-align: middle;
        padding: 3px 0;
    }

    .celda_numero {
        width: 48px;
        text-align: center;
    }

    .tabla_numero {
        width: 32px;
        height: 32px;
        border-collapse: collapse;
        margin: 0 auto;
        background-color: #5ca25b;
        border-radius: 50%;
    }

    .tabla_numero td {
        width: 32px;
        height: 32px;
        text-align: center;
        vertical-align: middle;
        color: #ffffff;
        font-size: 13px;
        font-weight: bold;
        padding: 0;
        line-height: 1;
    }

    .celda_icono {
        width: 70px;
        text-align: center;
        padding-right: 8px;
    }

    .icono_servicio {
        width: 52px;
        height: 52px;
        object-fit: contain;
        display: block;
        margin: 0 auto;
    }

    .celda_separador {
        width: 14px;
        text-align: center;
    }

    .linea_verde {
        width: 2px;
        height: 52px;
        background-color: #5ca25b;
        margin: 0 auto;
    }

    .celda_texto {
        padding-left: 10px;
    }

    .titulo_servicio {
        color: #082765;
        font-size: 13px;
        font-weight: bold;
        margin: 0 0 1px 0;
        padding: 0;
        line-height: 1.15em;
    }

    .descripcion_servicio {
        color: #465a72;
        font-size: 11px;
        font-weight: normal;
        margin: 0;
        padding: 0;
        line-height: 1.15em;
    }
</style>

@php
    $serviciosPdf = $servicios ?? collect();
@endphp

@if($serviciosPdf->isNotEmpty())
    <table class="contenedor_imagen_centrada">
        <tr>
            <td>
                <img
                    src="{{ public_path('storage/imagenes_cotizaciones/encabezado_servicios.png') }}"
                    class="encabezado_servicios"
                    alt="Servicios incluidos"
                >
            </td>
        </tr>
    </table>

    <table class="tabla_servicios">
        @foreach($serviciosPdf as $servicio)
            <tr>
                <td class="celda_numero">
                    <table class="tabla_numero">
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                        </tr>
                    </table>
                </td>
                <td class="celda_icono">
                    @if(!empty($servicio->imagen_path))
                        <img src="{{ $servicio->imagen_path }}" class="icono_servicio" alt="">
                    @endif
                </td>
                <td class="celda_separador">
                    <div class="linea_verde"></div>
                </td>
                <td class="celda_texto">
                    <div class="titulo_servicio">{{ $servicio->servicio }}</div>
                    <div class="descripcion_servicio">{{ $servicio->descripcion }}</div>
                </td>
            </tr>
        @endforeach
    </table>

    <table class="contenedor_imagen_centrada pie">
        <tr>
            <td>
                <img
                    src="{{ public_path('storage/imagenes_cotizaciones/pie_servicios.png') }}"
                    class="pie_servicios"
                    alt="Más que paneles, es tranquilidad"
                >
            </td>
        </tr>
    </table>
@endif
