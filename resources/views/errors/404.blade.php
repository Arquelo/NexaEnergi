@extends('templates.navbar_errors')

@section('title', config('app.name', 'NexaEnergi') . ' - Página no encontrada')

@section('content')

    @component('templates.seccion_principal', [
        'titulo' => 'Error 404',
        'subtitulo' => 'Lo sentimos, la página que buscas no existe.'
    ])

        <div class="card ne-card p-4 text-center mt-3">
            <i class="fa-solid fa-triangle-exclamation fa-4x mb-3" style="color: var(--ne-warning);"></i>

            <p class="mb-4" style="color: var(--ne-text-secondary);">
                Es posible que la página haya sido eliminada o que la URL sea incorrecta.
            </p>

            <a href="{{ url('/') }}" class="btn btn-primary">
                Regresar al inicio
            </a>
        </div>

    @endcomponent

@endsection
