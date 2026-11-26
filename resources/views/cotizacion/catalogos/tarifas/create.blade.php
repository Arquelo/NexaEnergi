<form class="row" id="registroForm" autocomplete="off">
    <x-formulario-input label="Tarifa" name="tarifa" col="col-md-12" type="text" required/>
    <x-formulario-input label="Costo" name="costo" col="col-md-12" type="number" required/>
    <x-formulario-input label="Pago Bimestral" name="pago_bimestral" col="col-md-12" type="number" required/>
    <x-formulario-input label="Pago Anual" name="pago_anual" col="col-md-12" type="number" required/>
    <x-formulario-select label="Tipo de Tarifa" name="tipo_tarifa_id" required col="col-md-6">
        @foreach($tipo_tarifas as $tipo)
            <option value="{{ $tipo->id }}">{{ $tipo->tipo_tarifa }}</option>
        @endforeach
    </x-formulario-select>
    <x-formulario-select label="Aplica Dac" name="aplica_informacion_dac" col="col-md-6" required>
        <option value="0">No</option>
        <option value="1">Si</option>
    </x-formulario-select>
    <div class="text-end">
        <x-boton texto="Registrar" onclick="registrar();"/>
    </div>
</form>
