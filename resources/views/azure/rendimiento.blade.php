@extends('templates.navbar')
@section('title', config('app.name', 'NexaEnergi') . ' - Rendimiento')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/page_agent_chat.css') }}">
@endpush

@section('content')
    <div class="ne-agent-shell">
        @include('azure.partials.nav')

        <header class="ne-report__head">
            <div>
                <div class="ne-agent__eyebrow">
                    <i class="fa-solid fa-chart-column"></i>
                    Rendimiento
                </div>
                <h1 class="ne-agent__title">Uso del asistente</h1>
                <p class="ne-report__lead">
                    Conversaciones de tu usuario, herramientas invocadas y tokens.
                    El costo es una estimación de {{ $reporte['modelo'] }}:
                    USD ${{ number_format($reporte['entrada_por_mil'], 5, '.', ',') }} por 1,000 tokens de entrada
                    y USD ${{ number_format($reporte['salida_por_mil'], 5, '.', ',') }} por 1,000 de salida.
                    No incluye el costo de Azure Functions.
                </p>
            </div>
        </header>

        <section class="ne-report__kpis" aria-label="Totales">
            <article class="ne-report__kpi">
                <span>Conversaciones</span>
                <strong>{{ number_format($reporte['totales']['conversaciones']) }}</strong>
            </article>
            <article class="ne-report__kpi">
                <span>Mensajes</span>
                <strong>{{ number_format($reporte['totales']['mensajes']) }}</strong>
            </article>
            <article class="ne-report__kpi">
                <span>Tokens de entrada</span>
                <strong>{{ number_format($reporte['totales']['tokens_entrada']) }}</strong>
            </article>
            <article class="ne-report__kpi">
                <span>Tokens de salida</span>
                <strong>{{ number_format($reporte['totales']['tokens_salida']) }}</strong>
            </article>
            <article class="ne-report__kpi">
                <span>Tokens totales</span>
                <strong>{{ number_format($reporte['totales']['tokens_totales']) }}</strong>
            </article>
            <article class="ne-report__kpi">
                <span>Herramientas usadas</span>
                <strong>{{ number_format($reporte['totales']['herramientas']) }}</strong>
            </article>
            <article class="ne-report__kpi ne-report__kpi--cost">
                <span>Costo estimado</span>
                <strong>{{ $reporte['totales']['costo'] }}</strong>
            </article>
        </section>

        <div class="ne-report__grid">
            <section class="ne-report__card" aria-labelledby="herramientasTitulo">
                <h2 id="herramientasTitulo">Herramientas más usadas</h2>
                @if($reporte['herramientas'] === [])
                    <p class="ne-report__empty">Todavía no hay herramientas registradas en tus conversaciones.</p>
                @else
                    <ul class="ne-report__bars">
                        @foreach($reporte['herramientas'] as $herramienta)
                            <li>
                                <div class="ne-report__bar-label">
                                    <span>{{ $herramienta['nombre'] }}</span>
                                    <strong>{{ $herramienta['usos'] }}</strong>
                                </div>
                                <div class="ne-report__bar" role="presentation">
                                    <span style="width: {{ $herramienta['porcentaje'] }}%"></span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="ne-report__card" aria-labelledby="conversacionesTitulo">
                <h2 id="conversacionesTitulo">Conversaciones</h2>
                @if($reporte['conversaciones'] === [])
                    <p class="ne-report__empty">Aún no hay conversaciones guardadas. Empieza una en el asistente.</p>
                @else
                    <div class="ne-report__list">
                        @foreach($reporte['conversaciones'] as $conversacion)
                            <article class="ne-report__row">
                                <header>
                                    <h3>{{ $conversacion['titulo'] }}</h3>
                                    <time>{{ $conversacion['fecha'] }}</time>
                                </header>
                                <dl>
                                    <div>
                                        <dt>Mensajes</dt>
                                        <dd>{{ number_format($conversacion['mensajes']) }}</dd>
                                    </div>
                                    <div>
                                        <dt>Entrada</dt>
                                        <dd>{{ number_format($conversacion['tokens_entrada']) }}</dd>
                                    </div>
                                    <div>
                                        <dt>Salida</dt>
                                        <dd>{{ number_format($conversacion['tokens_salida']) }}</dd>
                                    </div>
                                    <div>
                                        <dt>Total</dt>
                                        <dd>{{ number_format($conversacion['tokens_totales']) }}</dd>
                                    </div>
                                    <div>
                                        <dt>Costo</dt>
                                        <dd>{{ $conversacion['costo'] }}</dd>
                                    </div>
                                </dl>
                                @if($conversacion['herramientas'] === [])
                                    <p class="ne-report__muted">Sin herramientas en esta conversación.</p>
                                @else
                                    <ul class="ne-report__chips">
                                        @foreach($conversacion['herramientas'] as $herramienta)
                                            <li>{{ $herramienta['nombre'] }} · {{ $herramienta['usos'] }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection
