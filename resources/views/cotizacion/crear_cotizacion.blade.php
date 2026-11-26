@extends('templates.navbar')
@section('title', config('app.name', 'NexaEnergi') . ' - Crear Cotización')

@section('content')
    @component('templates.seccion_principal', [
        'titulo' => 'Bienvenido',
        'subtitulo' => 'Inicia tu cotización solar con los datos de tu recibo eléctrico.'
    ])
        <form id="registroForm">
            <div class="card ne-card p-3 p-md-4">
                <div class="row">
                    <x-formulario-select label="Cliente" name="cliente_id" col="col-md-12" class="mb-3" required>
                        @foreach($clientes as $cliente)
                            <option value="{{ $cliente->id }}" data-correo="{{ $cliente->correo ?? '' }}"
                                    data-telefono="{{ $cliente->telefono ?? '' }}">
                                {{ $cliente->nombre }}
                            </option>
                        @endforeach
                    </x-formulario-select>
                    <x-formulario-input label="Teléfono" name="telefono" col="col-md-6" class="mb-3" required/>
                    <x-formulario-input label="Correo" name="correo" col="col-md-6" class="mb-3"/>
                    <x-formulario-text-area label="Dirección" name="direccion" rows="3" col="col-md-12"/>
                    <x-formulario-input label="No. Servicio" name="numero_servicio" col="col-md-12" class="mb-3 mt-3"
                                        required/>
                    <x-formulario-select label="Tarifa" name="tarifa_id" id="fareSelect" col="col-md-6" class="mb-3"
                                         required>
                        @foreach($tarifas as $tarifa)
                            <option value="{{ $tarifa->id }}" data-costo="{{ $tarifa->costo }}">
                                {{ $tarifa->tarifa }}
                            </option>
                        @endforeach
                    </x-formulario-select>
                    <x-formulario-select label="Recibo" name="recibo_id" id="receiptSelect" col="col-md-6" class="mb-3"
                                         required>
                        @foreach($recibos as $recibo)
                            <option value="{{ $recibo->id }}">{{ $recibo->tipo_recibo }}</option>
                        @endforeach
                    </x-formulario-select>
                    <div class="col-12 text-center mt-4">
                        <label class="label">Precisión</label>
                    </div>
                    <div class="col-12 mb-2">
                        <div class="ne-progress">
                            <div id="precisionBar" class="ne-progress__bar" style="width: 0%; background:#aaa;"></div>
                        </div>
                    </div>
                    <div class="col-12 text-center mb-3">
                        <p id="precisionText" class="paragraph">Empieza a rellenar tus datos</p>
                    </div>
                    <div class="col-12">
                        <table class="table table-bordered text-center table-nexaenergi">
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
                        <input id="submitButton" class="button mb-4 mb-md-0" type="submit"
                               value="Iniciar cotización" onclick="registrar();"/>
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
            </div>
        </form>
    @endcomponent
@endsection
@push('scripts')
    <script src="{{ asset('js/cotizaciones/crear_cotizacion.js') }}" defer></script>
@endpush
