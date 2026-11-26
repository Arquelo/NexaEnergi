<style>
    .detalles_adicionales_linea_divisoria_1 {
        position: absolute;
        top: 350px;
        left: -45px;
        width: 120%;
        border-top: 2px solid black;
    }

    .detalles_adicionales_linea_divisoria_2 {
        position: absolute;
        top: 535px;
        left: -45px;
        width: 120%;
        border-top: 2px solid black;
    }

    .plan_pago_titulo {
        color: #082765;
        text-align: center;
        margin: 0 0 12px 0;
    }

    .plan_pago_tabla {
        width: 100%;
        border-collapse: collapse;
        margin: 0 auto;
    }

    .plan_pago_tabla td {
        text-align: center;
        vertical-align: middle;
        padding: 6px 10px;
    }

    .plan_pago_resaltado {
        color: #082765;
        font-size: 22px;
        font-weight: bold;
        text-align: center;
        margin: 8px 0 10px 0;
        line-height: 1.3em;
    }

    .plan_pago_subtitulo {
        color: #465a72;
        font-size: 14px;
        font-weight: normal;
        text-align: center;
        margin: 0;
        line-height: 1.35em;
    }
</style>
<h1>Así paga el sol tu recibo</h1>

<table width="100%" style="border-collapse: collapse;">
    <tr>
        <td style="width: 50%; padding: 10px; vertical-align: top;">
            <table>
                <tr>
                    <td style="width: 60px; vertical-align: top;">
                        <img src="{{ public_path('storage/imagenes_cotizaciones/panel_solar_icono.png') }}"
                            width="50px">
                    </td>
                    <td style="vertical-align: top; text-align: left;">
                        <h2>
                            Paneles Solares
                            <br>
                            <span>
                                Captan la energía y la convierten en corriente directa.
                            </span>
                        </h2>
                    </td>
                </tr>
            </table>
        </td>
        <td style="width: 50%; padding: 10px; vertical-align: top;">
            <table>
                <tr>
                    <td style="width: 60px; vertical-align: top;">
                        <img src="{{ public_path('storage/imagenes_cotizaciones/centro_de_carga_icono.png') }}"
                            width="40px">
                    </td>
                    <td style="vertical-align: top; text-align: left;">
                        <h2>
                            Centro de Carga
                            <br>
                            <span>
                                Se distribuye los kwh producidos en tu casa.
                            </span>
                        </h2>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td style="width: 50%; padding: 10px; vertical-align: top;">
            <table>
                <tr>
                    <td style="width: 60px; vertical-align: top;">
                        <img src="{{ public_path('storage/imagenes_cotizaciones/inversor_icono.png') }}" width="50px">
                    </td>
                    <td style="vertical-align: top; text-align: left;">
                        <h2>
                            Inversor
                            <br>
                            <span>
                                Convierten la energía directa en alterna
                            </span>
                        </h2>
                    </td>
                </tr>
            </table>
        </td>
        <td style="width: 50%; padding: 10px; vertical-align: top;">
            <table>
                <tr>
                    <td style="width: 60px; vertical-align: top;">
                        <img src="{{ public_path('storage/imagenes_cotizaciones/medidor_icono.png') }}" width="60px">
                    </td>
                    <td style="vertical-align: top; text-align: left;">
                        <h2>
                            Medidor
                        </h2>
                        <h3>
                            <span>
                                Medidor bidireccional que registra tu producción y tu consumo alternadamente.
                            </span>
                        </h3>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<div class="detalles_adicionales_linea_divisoria_1"></div>

<br><br><br>

<h1>Sistema de Monitoreo</h1>
<h2>
    <span>
        Reportes de generación del sistema por dia, semana, mes, anual a traves de su computadora, tablet o celular vía Wi-Fi
    </span>
</h2>

<br><br>

<div class="detalles_adicionales_linea_divisoria_2"></div>

<br>

<h1 class="plan_pago_titulo">Plan de pago</h1>

<table class="plan_pago_tabla">
    <tr>
        <td>
            <img src="{{ public_path('storage/imagenes_cotizaciones/50%_icono.png') }}" width="120px">
        </td>
    </tr>
    <tr>
        <td>
            <div class="plan_pago_resaltado">
                50% anticipo y 50% contra entrega
            </div>
            <div class="plan_pago_subtitulo">
                Liquidas hasta que tu sistema esté encendido y operando.
                <br><br>
                <span>
                    Para un mejor plan de pagos contactatemos y podremos hacer un acuerdo personalizado.
                </span>
            </div>
        </td>
    </tr>
</table>