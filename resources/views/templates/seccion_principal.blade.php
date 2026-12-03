@php
    $flujoCotizacion = $flujo_cotizacion ?? false;
    $tituloHtml = $titulo_html ?? null;
    $eyebrow = $eyebrow ?? 'NexaEnergi';
    $eyebrowIcon = $eyebrow_icon ?? 'fa-solid fa-bolt';
    $pasoActual = (int) ($paso_actual ?? 0);
    $pasosTotal = (int) ($pasos_total ?? 0);

    $pasosFlujo = [
        [
            'label' => 'Datos del cliente',
            'hint' => 'Recibo y consumo',
            'active' => request()->routeIs('crear_cotizacion'),
            'done' => session()->has('cotizacion_id') && ! request()->routeIs('crear_cotizacion'),
        ],
        [
            'label' => 'Paneles solares',
            'hint' => 'Selección de módulo',
            'active' => request()->routeIs('cot_seleccionar_panel'),
            'done' => request()->routeIs('cot_seleccionar_inversor', 'cotizaciones.*', 'cotizaciones.index'),
        ],
        [
            'label' => 'Inversores',
            'hint' => 'Equipo de conversión',
            'active' => request()->routeIs('cot_seleccionar_inversor'),
            'done' => request()->routeIs('cotizaciones.*', 'cotizaciones.index') && ! request()->routeIs('cot_seleccionar_inversor'),
        ],
        [
            'label' => 'Propuesta final',
            'hint' => 'Revisión y cierre',
            'active' => request()->routeIs('cotizaciones.*', 'cotizaciones.index') && ! request()->routeIs('cot_seleccionar_panel', 'cot_seleccionar_inversor', 'crear_cotizacion'),
            'done' => false,
        ],
    ];

    if ($flujoCotizacion && $pasoActual === 0) {
        foreach ($pasosFlujo as $index => $paso) {
            if ($paso['active']) {
                $pasoActual = $index + 1;
                break;
            }
        }
        $pasosTotal = count($pasosFlujo);
    }
@endphp

<div class="row ne-section align-items-stretch g-3 g-xl-4">
    <div class="col-lg-5 col-xl-5 ne-section__intro">
        <div class="w-100 ne-section__intro-inner">
            <div class="mainSection__left d-flex flex-column align-items-center align-items-lg-start justify-content-center">
                <div class="ne-section__eyebrow nexa-badge">
                    <i class="{{ $eyebrowIcon }}" aria-hidden="true"></i>
                    <span>{{ $eyebrow }}</span>
                </div>

                <h1 class="mainSection__header ne-section__title mx-1">
                    @if($tituloHtml)
                        {!! $tituloHtml !!}
                    @else
                        {{ $titulo ?? '' }}
                    @endif
                </h1>

                <p class="paragraph ne-section__subtitle text-center text-lg-start mx-1 mx-md-0">
                    {{ $subtitulo ?? '' }}
                </p>

                <div class="d-flex flex-row justify-content-center justify-content-lg-start mt-1 w-100">
                    <div class="mainSection__gradient"></div>
                </div>

                @if($flujoCotizacion)
                    <ol class="nexa-stepper mt-4 w-100" aria-label="Etapas de la cotización">
                        @foreach($pasosFlujo as $index => $paso)
                            @php
                                $estado = $paso['done'] ? 'is-done' : ($paso['active'] ? 'is-active' : 'is-pending');
                            @endphp
                            <li class="nexa-stepper__item {{ $estado }}">
                                <span class="nexa-stepper__marker" aria-hidden="true">
                                    @if($paso['done'])
                                        <i class="fa-solid fa-check"></i>
                                    @else
                                        {{ $index + 1 }}
                                    @endif
                                </span>
                                <span class="nexa-stepper__content">
                                    <strong>{{ $paso['label'] }}</strong>
                                    <small>{{ $paso['hint'] }}</small>
                                </span>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-7 col-xl-7 d-flex">
        <div class="ne-section__panel">
            {{ $slot }}
        </div>
    </div>
</div>
