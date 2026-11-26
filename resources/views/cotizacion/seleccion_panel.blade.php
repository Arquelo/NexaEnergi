@extends('templates.navbar')
@section('title', env('APP_NAME') . ' - Seleccionar Panel')

@section('content')
    @component('templates.seccion_principal', [
        'titulo' => 'Paneles',
        'subtitulo' => 'Elige tu panel para empezar la cotización.'
    ])
        <div class="row">
            @foreach($productos as $producto)
                <div class="col-md-6 mb-3">
                    @component('cotizacion.componentes.seleccionar_producto', ['producto' => $producto])
                    @endcomponent
                </div>
            @endforeach
        </div>
    @endcomponent
@endsection
@push('scripts')
    <script src="{{ asset('js/cotizaciones/seleccionar_panel.js') }}" defer></script>
@endpush
