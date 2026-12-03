@extends('templates.navbar')
@section('title', env('APP_NAME') . ' - Crear Cotización')

@section('content')
@component('templates.seccion_principal', [
    'flujo_cotizacion' => true,
    'eyebrow' => 'Cierre de propuesta',
    'eyebrow_icon' => 'fa-solid fa-file-circle-check',
    'titulo_html' => 'Revisa y confirma <span class="nexa-energy-text">tu cotización.</span>',
    'subtitulo' => 'Valida productos, servicios y documentos antes de finalizar, descargar o enviar la propuesta al cliente.',
])
<div class="nexa-glass-card ne-card p-3 p-md-4">
<div class="nexa-form-header mb-3">
    <div class="nexa-form-header__icon" aria-hidden="true">
        <i class="fa-solid fa-file-circle-check"></i>
    </div>
    <div class="nexa-form-header__copy">
        <h2 class="nexa-form-header__title">Propuesta final</h2>
        <p class="nexa-form-header__subtitle">Revisa totales, servicios y documentos de la cotización.</p>
    </div>
    <span class="nexa-form-header__step">Paso 4 de 4</span>
</div>
<div class="col-md-12 mb-3 text-end">
    <a class="btn btn-primary mt-2" href="{{ route('cotizaciones.editarCotizacion', session('cotizacion_id')) }}">Editar
        Productos</a>
    <x-boton texto="Servicios" id="serviciosBtn" icon="fa-solid fa-screwdriver-wrench" class="mt-2"
        onClick="gestionarServicios({{ $cotizacion->id }})"></x-boton>
    <x-boton texto="Finalizar Cotización" id="registrarBtn" icon="fa-solid fa-circle-check" class="mt-2"
        onClick="finalizarCotizacion({{ $cotizacion->id }})"></x-boton>
    @if(blank($cotizacion->correo))
        <x-boton texto="Enviar Al Correo" id="enviarCorreoBtn" icon="fa-solid fa-envelope-circle-check"
            color="secondary" class="mt-2" disabled></x-boton>
    @else
        <x-boton texto="Enviar Al Correo" id="enviarCorreoBtn" icon="fa-solid fa-envelope-circle-check"
            class="mt-2" onClick="enviarCorreo({{ $cotizacion->id }})"></x-boton>
    @endif
    <x-boton texto="Descargar Pdf" id="descargarPdfBtn" icon="fa-solid fa-file-pdf" class="mt-2"
        onClick="descargarPdf({{ $cotizacion->id }})"></x-boton>
</div>
<div class="row">
    <div class="col-4 mb-3">
        <label class="label" for="telefono">No.Servicio: {{ $cotizacion->numero_servicio }}</label>
    </div>
    <div class="col-4 mb-3">
        <label class="label" for="telefono">Fecha: {{ $cotizacion->fecha_inicial }}</label>
    </div>
    <div class="col-4 mb-3">
        <label class="label" for="telefono">Vigencia: {{ $cotizacion->fecha_final }}</label>
    </div>
</div>
<div class="col-md-12 mb-3">
    <table class="table table-hover table-bordered border-secondary table-allelectric" id="cotizacionTable">
        <thead class="th-tabla">
            <tr>
                <th scope="col">Descripción</th>
                <th scope="col">Precio Unitario</th>
                <th scope="col">Unidades</th>
                <th scope="col">Total</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>
</div>
<div class="col-md-6">
    <table class="table table-hover table-bordered border-secondary table-allelectric">
        <thead class="th-tabla">
            <tr>
                <th colspan="2">
                    <h2>Totales</h2>
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <h3>Subtotal:</h3>
                </td>
                <td>
                    <h3>
                        ${{ number_format($totales['subtotal'], 2) }}
                    </h3>
                </td>
            </tr>
            <tr>
                <td>
                    <h3>Iva:</h3>
                </td>
                <td>
                    <h3>
                        ${{ number_format($totales['iva'], 2) }}
                    </h3>
                </td>
            </tr>
            <tr>
                <td>
                    <h3>Ahorro:</h3>
                </td>
                <td>
                    <h3>
                        {{ $cotizacion->cliente->descuento !== true ? 'SIN DESCUENTO' : '$' . number_format($totales['ahorro'], 2) }}
                    </h3>
                </td>
            </tr>
            <tr>
                <td>
                    <h3>Total:</h3>
                </td>
                <td>
                    <h3>
                        ${{ number_format($totales['total'], 2) }}
                    </h3>
                </td>
            </tr>
        </tbody>
    </table>
</div>
</div>
@endcomponent
@endsection
@push('scripts')
<script src="{{ asset('js/cotizaciones/gestionar_cotizacion.js') }}" defer></script>
@endpush