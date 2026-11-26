@extends('templates.navbar')
@section('title', env('APP_NAME') . ' - Seleccionar Panel')

@section('content')
    @component('templates.seccion_principal', [
        'titulo' => 'Inversores',
        'subtitulo' => 'Selecciona un inversor de preferencia, tener en cuenta que de manera automatica calculara el mas adecuado'
    ])
        <div class="mb-3 d-flex justify-content-center">
            <button id="btn-calcular-automatico" class="btn btn-primary"><i class="fa-solid fa-calculator"></i> Calcular en automático</button>
        </div>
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
        <script src="{{ asset('js/cotizaciones/seleccionar_inversor.js') }}" defer></script>
@endpush
