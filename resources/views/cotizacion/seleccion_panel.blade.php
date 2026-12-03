@extends('templates.navbar')
@section('title', env('APP_NAME') . ' - Seleccionar Panel')

@section('content')
    @component('templates.seccion_principal', [
        'flujo_cotizacion' => true,
        'eyebrow' => 'Selección de paneles',
        'eyebrow_icon' => 'fa-solid fa-solar-panel',
        'titulo_html' => 'Elige el módulo <span class="nexa-energy-text">ideal para tu proyecto.</span>',
        'subtitulo' => 'Compara potencia, eficiencia y características de cada panel para ajustar la generación estimada de la cotización.',
    ])
        <div class="nexa-glass-card ne-card p-3 p-md-4">
            <div class="nexa-form-header mb-3">
                <div class="nexa-form-header__icon" aria-hidden="true">
                    <i class="fa-solid fa-solar-panel"></i>
                </div>
                <div class="nexa-form-header__copy">
                    <h2 class="nexa-form-header__title">Paneles solares</h2>
                    <p class="nexa-form-header__subtitle">Selecciona el panel que mejor se adapte al consumo capturado.</p>
                </div>
                <span class="nexa-form-header__step">Paso 2 de 4</span>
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
    <script src="{{ asset('js/cotizaciones/seleccionar_panel.js') }}" defer></script>
@endpush
