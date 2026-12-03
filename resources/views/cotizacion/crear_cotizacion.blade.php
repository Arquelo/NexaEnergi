@extends('templates.navbar')
@section('title', config('app.name', 'NexaEnergi') . ' - Crear Cotización')

@section('content')
    @component('templates.seccion_principal', [
        'flujo_cotizacion' => true,
        'eyebrow' => 'Cotizador solar inteligente',
        'eyebrow_icon' => 'fa-solid fa-bolt',
        'titulo_html' => 'Transforma energía <span class="nexa-energy-text">en oportunidades.</span>',
        'subtitulo' => 'Captura los datos del cliente y del recibo eléctrico para iniciar una propuesta fotovoltaica personalizada.',
    ])
        <form id="registroForm" class="nexa-glass-card ne-card p-3 p-md-4">
            <div class="nexa-form-header">
                <div class="nexa-form-header__icon" aria-hidden="true">
                    <i class="fa-solid fa-file-invoice"></i>
                </div>
                <div class="nexa-form-header__copy">
                    <h2 class="nexa-form-header__title">Nueva cotización</h2>
                    <p class="nexa-form-header__subtitle">Completa la información del cliente, la tarifa y los consumos del recibo.</p>
                </div>
                <span class="nexa-form-header__step">Paso 1 de 4</span>
            </div>

            <div class="row">
                <x-formulario-select label="Cliente" name="cliente_id" col="col-md-12" class="mb-3" icon="fa-solid fa-user" required>
                    @foreach($clientes as $cliente)
                        <option value="{{ $cliente->id }}" data-correo="{{ $cliente->correo ?? '' }}"
                                data-telefono="{{ $cliente->telefono ?? '' }}">
                            {{ $cliente->nombre }}
                        </option>
                    @endforeach
                </x-formulario-select>
                <x-formulario-input label="Teléfono" name="telefono" col="col-md-6" class="mb-3" icon="fa-solid fa-phone" required/>
                <x-formulario-input label="Correo" name="correo" col="col-md-6" class="mb-3" icon="fa-solid fa-envelope"/>
                <x-formulario-text-area label="Dirección" name="direccion" rows="3" col="col-md-12" icon="fa-solid fa-location-dot"/>
                <x-formulario-input label="No. Servicio" name="numero_servicio" col="col-md-12" class="mb-3 mt-3"
                                    icon="fa-solid fa-hashtag" required/>
                <x-formulario-select label="Tarifa" name="tarifa_id" id="fareSelect" col="col-md-6" class="mb-3"
                                     icon="fa-solid fa-bolt" required>
                    @foreach($tarifas as $tarifa)
                        <option value="{{ $tarifa->id }}" data-costo="{{ $tarifa->costo }}">
                            {{ $tarifa->tarifa }}
                        </option>
                    @endforeach
                </x-formulario-select>
                <x-formulario-select label="Recibo" name="recibo_id" id="receiptSelect" col="col-md-6" class="mb-3"
                                     icon="fa-solid fa-receipt" required>
                    @foreach($recibos as $recibo)
                        <option value="{{ $recibo->id }}">{{ $recibo->tipo_recibo }}</option>
                    @endforeach
                </x-formulario-select>

                <div class="col-12">
                    <div class="nexa-precision" role="status" aria-live="polite">
                        <div class="nexa-precision__head">
                            <span class="nexa-precision__label">
                                <i class="fa-solid fa-gauge-high" aria-hidden="true"></i>
                                Completitud de consumos
                            </span>
                            <span class="nexa-precision__value" id="precisionPercent">0%</span>
                        </div>
                        <div class="ne-progress nexa-progress">
                            <div id="precisionBar" class="ne-progress__bar nexa-progress__bar" style="width: 0%;"></div>
                        </div>
                        <p id="precisionText" class="nexa-precision__hint paragraph">Empieza a rellenar tus datos</p>
                    </div>
                </div>

                <div class="col-12">
                    <table class="table table-bordered text-center table-nexaenergi nexa-table">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Consumo</th>
                            <th>Precio</th>
                        </tr>
                        </thead>
                        <tbody id="tableBody">
                        <tr>
                            <td>1</td>
                            <td><input class="form-control border-input consumo-input" value="0"></td>
                            <td class="precio-cell">$0.00</td>
                        </tr>
                        </tbody>
                    </table>
                </div>

                <div class="col-12 col-lg-12 d-flex justify-content-center">
                    <button id="submitButton" class="button nexa-btn-primary mb-4 mb-md-0" type="submit"
                            onclick="registrar();">
                        <span>Iniciar cotización</span>
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </button>
                </div>
                <div class="text-center">
                    <p>
                        <small class="text-secondary">
                            Al continuar, aceptas los
                            <a href="{{ $terminos }}" target="_blank">Términos de servicio</a>
                            y la
                            <a href="{{ $privacidad }}" target="_blank">Política de privacidad</a>
                        </small>
                    </p>
                </div>
            </div>
        </form>
    @endcomponent
@endsection
@push('scripts')
    <script src="{{ asset('js/cotizaciones/crear_cotizacion.js') }}" defer></script>
@endpush
