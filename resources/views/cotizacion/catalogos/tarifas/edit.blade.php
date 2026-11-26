<form class="row" id="editForm" autocomplete="off">
    <x-formulario-input label="Tarifa" name="tarifa" col="col-md-12" type="text" value="{{ $Tarifa->tarifa }}"
                        required/>
    <x-formulario-input label="Costo" name="costo" col="col-md-12" type="number" value="{{ $Tarifa->costo }}"
                        required/>
    <x-formulario-input label="Pago Bimestral" name="pago_bimestral" col="col-md-12" type="number"
                        value="{{ $Tarifa->pago_bimestral }}" required/>
    <x-formulario-input label="Pago Anual" name="pago_anual" col="col-md-12" type="number"
                        value="{{ $Tarifa->pago_anual }}" required/>
    <x-formulario-select label="Tipo de Tarifa" name="tipo_tarifa_id" required col="col-md-12">
        @foreach($tipo_tarifas as $tipo)
            <option value="{{ $tipo->id }}" {{ $Tarifa->tipo_tarifa_id == $tipo->id ? 'selected' : '' }}>
                {{ $tipo->tipo_tarifa }}
            </option>
        @endforeach
    </x-formulario-select>
    <x-formulario-select label="Tipo de Tarifa" name="tipo_tarifa_id" required col="col-md-6" disabled>
        @foreach($tipo_tarifas as $tipo)
            <option value="{{ $tipo->id }}" {{ $Tarifa->tipo_tarifa_id == $tipo->id ? 'selected' : '' }}>
                {{ $tipo->tipo_tarifa }}
            </option>
        @endforeach
    </x-formulario-select>
    <x-formulario-select label="Aplica Dac" name="aplica_informacion_dac" col="col-md-6" disabled>
        <option value="0" {{ $Tarifa->aplica_informacion_dac == 0 ? 'selected' : '' }} >No</option>
        <option value="1" {{ $Tarifa->aplica_informacion_dac == 1 ? 'selected' : '' }}>Si</option>
    </x-formulario-select>
    <div class="text-end">
        <x-boton texto="Actualizar" onclick="update({{ $Tarifa->id }});"/>
    </div>
</form>
