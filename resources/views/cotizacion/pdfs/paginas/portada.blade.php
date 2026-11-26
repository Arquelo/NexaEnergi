<style>
    .pagina {
        position: absolute;
        top: -13px;
        left: -45px;
        width: 120%;
        height: 140%;
        background-color: #000f4c;
        z-index: -1;
    }

    .portada {
        width: 792px;
        position: absolute;
        top: -13px;
        left: -45px;
    }

    .contenido_portada {
        width: 100%;
        margin-top: 800px;
    }

    .tabla_portada {
        width: 100%;
        height: 100vh;
        border-collapse: collapse;
        table-layout: fixed;
    }

    .tabla_portada td {
        width: 50%;
        padding: 0px;
        color: white;
        vertical-align: top;
    }
</style>
<div class="pagina"></div>

<img src="{{ public_path('storage/imagenes_cotizaciones/portada.png') }}" class="portada">

<br>

<div class="contenido_portada">
    <table class="tabla_portada">
        <tr>
            <td><h1 style="color:white">Cliente:</h1></td>
            <td><h1 style="color:white">Dirección:</h1></td>
        </tr>
        <tr>
            <td><h3 style="color:white">{{ $datos_generales['cliente'] ?? '' }}</h3></td>
            <td><h3 style="color:white">{{ $datos_generales['direccion'] ?? '' }}</h3></td>
        </tr>
        <br><br>
        <tr>
            <td><h1 style="color:white">Comercial:</h1></td>
            <td><h1 style="color:white">Fecha:</h1></td>
        </tr>
        <tr>
            <td><h3 style="color:white">{{ $datos_generales['comercial'] ?? '' }}</h3></td>
            <td><h3 style="color:white">{{ $datos_generales['fecha_inicial'] ?? '' }}</h3></td>
        </tr>
    </table>
</div>
