<style>
    .titulo_casos_exito {
        text-align: center;
        color: #082765;
        font-size: 26px;
        font-weight: bold;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin-top: -15px;
        margin-bottom: 12px;
        display: block;
    }

    .tabla_casos_exito {
        width: 100%;
        border-collapse: collapse;
        margin: 0 auto;
    }

    .tabla_casos_exito td {
        width: 50%;
        text-align: center;
        vertical-align: middle;
        padding: 4px 8px;
    }

    .img_caso_exito {
        width: 225px;
        height: auto;
        display: block;
        margin: 0 auto;
        border-radius: 10px;
    }
</style>

<div class="titulo_casos_exito">
    CASOS DE ÉXITO
</div>

@php
    $img5 = file_exists(public_path('storage/imagenes_cotizaciones/caso_exito_5.png'))
        ? 'caso_exito_5.png'
        : 'csao_exito_5.png';
@endphp

<table class="tabla_casos_exito">
    <tr>
        <td>
            <img src="{{ public_path('storage/imagenes_cotizaciones/caso_exito_1.png') }}" class="img_caso_exito">
        </td>
        <td>
            <img src="{{ public_path('storage/imagenes_cotizaciones/caso_exito_2.png') }}" class="img_caso_exito">
        </td>
    </tr>
    <tr>
        <td>
            <img src="{{ public_path('storage/imagenes_cotizaciones/caso_exito_3.png') }}" class="img_caso_exito">
        </td>
        <td>
            <img src="{{ public_path('storage/imagenes_cotizaciones/caso_exito_4.png') }}" class="img_caso_exito">
        </td>
    </tr>
    <tr>
        <td>
            <img src="{{ public_path('storage/imagenes_cotizaciones/' . $img5) }}" class="img_caso_exito">
        </td>
        <td>
            <img src="{{ public_path('storage/imagenes_cotizaciones/caso_exito_6.png') }}" class="img_caso_exito">
        </td>
    </tr>
</table>
