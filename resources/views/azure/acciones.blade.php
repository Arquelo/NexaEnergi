@extends('templates.navbar')
@section('title', config('app.name', 'NexaEnergi') . ' - Acciones')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/page_agent_chat.css') }}">
@endpush

@section('content')
    <div class="ne-agent-shell">
        @include('azure.partials.nav')

        <header class="ne-report__head">
            <div>
                <div class="ne-agent__eyebrow">
                    <i class="fa-solid fa-list-check"></i>
                    Acciones
                </div>
                <h1 class="ne-agent__title">Qué puede hacer el agente</h1>
                <p class="ne-report__lead">
                    Estas son las herramientas del contrato
                    @if($catalogo['version'])
                        v{{ $catalogo['version'] }}
                    @endif
                    . El asistente solo opera lo que aparece aquí.
                </p>
            </div>
            <p class="ne-report__count">{{ $catalogo['total'] }} acciones</p>
        </header>

        @if(!$catalogo['disponible'])
            <p class="ne-report__empty">{{ $catalogo['motivo'] }}</p>
        @endif

        <div class="ne-actions">
            @foreach($catalogo['grupos'] as $grupo)
                <section class="ne-report__card" aria-labelledby="grupo-{{ \Illuminate\Support\Str::slug($grupo['nombre']) }}">
                    <header class="ne-actions__group-head">
                        <h2 id="grupo-{{ \Illuminate\Support\Str::slug($grupo['nombre']) }}">{{ $grupo['nombre'] }}</h2>
                        @if($grupo['limite'])
                            <p>{{ $grupo['limite'] }}</p>
                        @endif
                    </header>
                    <ul class="ne-actions__list">
                        @foreach($grupo['acciones'] as $accion)
                            <li>
                                <div class="ne-actions__top">
                                    <strong>{{ $accion['resumen'] }}</strong>
                                    <span class="ne-actions__tipo ne-actions__tipo--{{ strtolower($accion['metodo']) }}">{{ $accion['tipo'] }}</span>
                                </div>
                                <code>{{ $accion['id'] }}</code>
                                @if($accion['confirmacion'])
                                    <em>Pide confirmación antes de ejecutarla.</em>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endforeach

            <section class="ne-report__card ne-actions__limits" aria-labelledby="reglasTitulo">
                <h2 id="reglasTitulo">Lo que no hace</h2>
                <ul>
                    @foreach($catalogo['reglas'] as $regla)
                        <li>{{ $regla }}</li>
                    @endforeach
                </ul>
                <h3>Fuera del contrato</h3>
                <ul>
                    @foreach($catalogo['fuera'] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </section>
        </div>
    </div>
@endsection
