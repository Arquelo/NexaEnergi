{{-- ============================
    ESTILOS GENERALES DEL PDF
================================ --}}
<style>

    @page :first {
        margin-top: 0px;
        margin-bottom: 0px;
    }

    @page {
        margin-top: 120px;
        margin-bottom: 80px;
    }

    .page-break {
        page-break-after: always;
    }

    .header {
        position: fixed;
        top: -90px;
        left: 0;
        right: 0;
        text-align: center;
        background: transparent;
        z-index: 99;
    }

    .footer {
        position: fixed;
        bottom: -75px;
        left: 0;
        right: 0;
        width: 100%;
        text-align: left;
        color: #555;
        z-index: 99;
    }

    .footer-page-number:after {
        content: counter(page);
    }

    :root {
        --darkBlue: #010f4c;
        --white: #fff;
        --red: #c64023;
        --linkSize: 1.5rem;
        --scrollableSize: 8rem;
        --containerMarginLeft: 8rem;
    }

    @font-face {
        font-family: Book;
        src: url("file://{{ public_path('fonts/BiennaleBook.ttf') }}") format("truetype");
        font-weight: normal;
    }

    body {
        font-family: "Book, sans-serif";
    }

    h1, h2, h3, h4, h5, h6, p {
        color: #334577;
        margin: 0 !important;
        padding: 0 !important;
        line-height: 1.2em !important;
        display: flex;
    }

    h1 {
        color: #082765;
    }

    span {
        color: #465a72;
        font-family: Book;
        font-weight: normal;
        margin: 0 !important;
        padding: 0 !important;
        line-height: 0.8em !important;
    }

    .estilo_principal {
        color: #334577;
        margin: 0 !important;
        padding: 0 !important;
        line-height: 0.8em !important;
    }

    .estilo_span {
        color: #465a72;
        font-family: Book;
        font-weight: normal;
        margin: 0 !important;
        padding: 0 !important;
        line-height: 0.8em !important;
    }


</style>

{{-- =========================================================
    PORTADA (NO debe tener header ni footer)
========================================================= --}}
@include('cotizacion.pdfs.paginas.portada', $datos_generales)

<div class="page-break"></div>

{{-- =========================================================
    HEADER y FOOTER
========================================================= --}}
<div class="header">
    <img src="{{ public_path('storage/imagenes_cotizaciones/cabecera.png') }}" width="100%">
</div>

<div class="footer">
    <img src="{{ public_path('storage/imagenes_cotizaciones/pie.png') }}" width="110%" style="margin-left:-25px">
</div>

{{-- =========================================================--}}
{{--    CONTENIDO DEL PDF--}}
{{--========================================================= --}}
@include('cotizacion.pdfs.paginas.quienes_somos')

<div class="page-break"></div>

@include('cotizacion.pdfs.paginas.objetivo_de_la_empresa')

<div class="page-break"></div>

@include('cotizacion.pdfs.paginas.propuesta_de_proyecto', ['propuesta_cotizacion' => $propuesta_cotizacion, 'totales' => $totales, 'datos_generales' => $datos_generales])

@if(($servicios ?? collect())->isNotEmpty())
    <div class="page-break"></div>

    @include('cotizacion.pdfs.paginas.servicios', ['servicios' => $servicios])
@endif

<div class="page-break"></div>

@include('cotizacion.pdfs.paginas.informacion_tarifa_empresarial', ['informacion_tarifa' => $informacion_tarifa])

<div class="page-break"></div>

@include('cotizacion.pdfs.paginas.corrida_financiera_grafica_empresarial', ['corrida_finaciera_25_anios' => $corrida_finaciera_25_anios, 'grafica_corrida_finaciera_25_anios_path' => $grafica_corrida_finaciera_25_anios_path])

<div class="page-break"></div>

@include('cotizacion.pdfs.paginas.datos_clave', ['datos_clave' => $datos_clave])

<div class="page-break"></div>

@include('cotizacion.pdfs.paginas.consumo_produccion', [
    'grafica_consumo_produccion' => $grafica_consumo_produccion,
    'tabla_consumo_produccion' => $tabla_consumo_produccion,
    'tipo_tarifa_id' => $tipo_tarifa_id,
])

<div class="page-break"></div>

@include('cotizacion.pdfs.paginas.detalles_adicionales')

<div class="page-break"></div>

@include('cotizacion.pdfs.paginas.garantias_y_consumos', [
    'datos_generales' => $datos_generales,
    'grafica_generacion_anual' => $grafica_generacion_anual,
    'tipo_tarifa_id' => $tipo_tarifa_id,
])

<div class="page-break"></div>

@include('cotizacion.pdfs.paginas.casos_exito')

<div class="page-break"></div>

@include('cotizacion.pdfs.paginas.cierre')
