<style>
    .linea_divisoria_propuesta {
        width: 100%;
        border-top: 2px solid #082765;
        margin: 55px 0 35px 0;
    }

    .titulo_propuesta_diseno {
        text-align: center;
        color: #082765;
        margin-top: 20px;
        margin-bottom: 20px;
    }

    .imagen_propuesta_diseno {
        width: 84%;
        display: block;
        margin: 0 auto;
    }

    .contenedor_propuesta_diseno {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    .contenedor_propuesta_diseno td {
        text-align: center;
        vertical-align: middle;
        padding: 0;
    }

    .tabla_generacion_anual {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    .tabla_generacion_anual td {
        vertical-align: top;
        padding: 0;
    }

    .celda_info_generacion {
        width: 48%;
        padding-right: 16px !important;
    }

    .celda_grafica_generacion {
        width: 52%;
        text-align: center;
    }

    .imagen_grafica_generacion {
        width: 100%;
        max-width: 380px;
        display: block;
        margin: 0 auto;
    }
</style>

<table width="100%" style="border-collapse: collapse;">
    <tr>
        <td colspan="2" style="text-align: center; width: 100%;">
            <img src="{{ public_path('storage/imagenes_cotizaciones/garantias_icono.png') }}"
                 style="margin: 0 auto; display: block;">
            <h1>Garantías</h1>
            <br>
        </td>
    </tr>
    <tr>
        <td style="width: 60%; vertical-align: top;">
            <h2>Paneles Solares</h2>
            <h2>
                <span>
                    Garantía de 25 años de <br>
                    eficiencia de producción y <br>
                    10 años de producto por <br>
                    parte de la empresa <br>
                </span>
            </h2>
        </td>

        <td style="width: 40%; vertical-align: top;">
            <h2>Inversores</h2>
            <h2>
                <span>
                    10 años de garantía en <br>
                    el inversor
                </span>
            </h2>
        </td>
    </tr>
</table>

<div class="linea_divisoria_propuesta"></div>

<h1 class="titulo_propuesta_diseno">Generación anual estimada</h1>

<table class="tabla_generacion_anual">
    <tr>
        <td class="celda_info_generacion">
            <h2>
                <span>
                    • El sistema fotovoltaico sufre 2% de degradación el primer año y un 0.5% a partir del segundo año. 
                </span>
            </h2>
            <br>
            <h2>
                <span>
                    • Recomendamos adquirir nuestra póliza de mantenimiento para asegurar el correcto desempeño del sistema. 
                </span>
            </h2>
        </td>
        <td class="celda_grafica_generacion">
            @if(!empty($grafica_generacion_anual))
                <img
                    src="{{ $grafica_generacion_anual }}"
                    class="imagen_grafica_generacion"
                    alt="Generación anual estimada"
                >
            @endif
        </td>
    </tr>
</table>

@if(!empty($datos_generales['instalacion_prevista_path']))
    <div class="page-break"></div>

    <h1 class="titulo_propuesta_diseno">Propuesta de Diseño</h1>

    <table class="contenedor_propuesta_diseno">
        <tr>
            <td>
                <img
                    src="{{ $datos_generales['instalacion_prevista_path'] }}"
                    class="imagen_propuesta_diseno"
                    alt="Propuesta de diseño"
                >
            </td>
        </tr>
    </table>
@endif
