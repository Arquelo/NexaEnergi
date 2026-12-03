@extends('templates.navbar')
@section('title', env('APP_NAME') . ' - Seleccionar Panel')

@section('content')
    @component('templates.seccion_principal', [
        'flujo_cotizacion' => true,
        'eyebrow' => 'Selección de inversores',
        'eyebrow_icon' => 'fa-solid fa-bolt',
        'titulo_html' => 'Convierte la energía <span class="nexa-energy-text">con el inversor adecuado.</span>',
        'subtitulo' => 'Elige un inversor de preferencia o deja que el sistema calcule automáticamente la opción más adecuada para tu arreglo.',
    ])
        <div class="nexa-glass-card ne-card p-3 p-md-4">
            <div class="nexa-form-header mb-3">
                <div class="nexa-form-header__icon" aria-hidden="true">
                    <i class="fa-solid fa-bolt"></i>
                </div>
                <div class="nexa-form-header__copy">
                    <h2 class="nexa-form-header__title">Inversores</h2>
                    <p class="nexa-form-header__subtitle">Define el equipo de conversión para completar la propuesta técnica.</p>
                </div>
                <span class="nexa-form-header__step">Paso 3 de 4</span>
            </div>
            <div class="mb-3 d-flex justify-content-center">
                <button id="btn-calcular-automatico" class="btn btn-primary nexa-btn-primary">
                    <i class="fa-solid fa-calculator"></i> Calcular en automático
                </button>
            </div>
            <div class="row">
                @foreach($productos as $producto)
                    <div class="col-md-6 mb-3">
                        @component('cotizacion.componentes.seleccionar_producto', ['producto' => $producto])
                        @endcomponent
                    </div>
                @endforeach
            </div>
        </div>
    @endcomponent
@endsection
@push('scripts')
        <script src="{{ asset('js/cotizaciones/seleccionar_inversor.js') }}" defer></script>
@endpush
