<form class="row" id="editForm" autocomplete="off">
    <x-formulario-input label="Kwh Mensuales" name="kwh_mensuales" col="col-md-6" type="number"
                        value="{{ $tarifa->kwh_mensuales }}"
                        required/>
    <x-formulario-input label="Kwh Anual" name="kwh_anual" col="col-md-6" type="number"
                        value="{{ $tarifa->kwh_anual }}"
                        required/>
    <x-formulario-input label="Promedio Consumo Mensual" name="promedio_consumo_mensual" col="col-md-6" type="number"
                        value="{{ $tarifa->promedio_consumo_mensual }}" required/>
    <x-formulario-input label="Promedio Consumo Bimestral" name="promedio_consumo_bimestral" col="col-md-6"
                        type="number"
                        value="{{ $tarifa->promedio_consumo_bimestral }}" required/>
    <x-formulario-input label="Temperatura Promedio Verano" name="temperatura_promedio_verano" col="col-md-6"
                        type="number"
                        value="{{ $tarifa->temperatura_promedio_verano }}" required/>
    <x-formulario-select label="Mostrar Descripción Tarifa Domestica" name="mostrar_descripcion_tarifa_domestica"
                         col="col-md-6" required>
        <option value="1" {{ $tarifa->mostrar_descripcion_tarifa_domestica == 1 ? 'selected' : '' }}>Si</option>
        <option value="0" {{ $tarifa->mostrar_descripcion_tarifa_domestica == 0 ? 'selected' : '' }} >No</option>
    </x-formulario-select>
    <x-formulario-select label="Mostrar Subsidio General" name="subsidio_general" col="col-md-6" required>
        <option value="1" {{ $tarifa->subsidio_general == 1 ? 'selected' : '' }}>Si</option>
        <option value="0" {{ $tarifa->subsidio_general == 0 ? 'selected' : '' }}>No</option>
    </x-formulario-select>
    <x-formulario-select label="Mostrar Subsidio Verano" name="subsidio_verano" col="col-md-6" required>
        <option value="1" {{ $tarifa->subsidio_verano == 1 ? 'selected' : '' }}>Si</option>
        <option value="0" {{ $tarifa->subsidio_verano == 0 ? 'selected' : '' }}>No</option>
    </x-formulario-select>
    <x-formulario-select label="Mostrar Detalles Generales" name="mostrar_detalles_generales" col="col-md-6" required>
        <option value="1" {{ $tarifa->mostrar_detalles_generales == 1 ? 'selected' : '' }}>Si</option>
        <option value="0" {{ $tarifa->mostrar_detalles_generales == 0 ? 'selected' : '' }}>No</option>
    </x-formulario-select>
    <x-formulario-select label="Mostrar Consumo Fijo Anual" name="mostrar_consumo_fijo_anual" col="col-md-6" required>
        <option value="1" {{ $tarifa->mostrar_consumo_fijo_anual == 1 ? 'selected' : '' }}>Si</option>
        <option value="0" {{ $tarifa->mostrar_consumo_fijo_anual == 0 ? 'selected' : '' }}>No</option>
    </x-formulario-select>
    <x-formulario-select label="Mostrar Consumo Temporada" name="mostrar_consumo_temporada" col="col-md-6" required>
        <option value="1" {{ $tarifa->mostrar_consumo_temporada == 1 ? 'selected' : '' }}>Si</option>
        <option value="0" {{ $tarifa->mostrar_consumo_temporada == 0 ? 'selected' : '' }}>No</option>
    </x-formulario-select>
    <x-formulario-select label="Mostrar Detalles Fuera de Verano" name="mostrar_detalles_fuera_verano" col="col-md-6"
                         required>
        <option value="1" {{ $tarifa->mostrar_detalles_fuera_verano == 1 ? 'selected' : '' }}>Si</option>
        <option value="0" {{ $tarifa->mostrar_detalles_fuera_verano == 0 ? 'selected' : '' }}>No</option>
    </x-formulario-select>
    <x-formulario-select label="Mostrar Detalles Verano" name="mostrar_detalles_verano" col="col-md-6" required>
        <option value="1" {{ $tarifa->mostrar_detalles_verano == 1 ? 'selected' : '' }}>Si</option>
        <option value="0" {{ $tarifa->mostrar_detalles_verano == 0 ? 'selected' : '' }}>No</option>
    </x-formulario-select>
    <x-formulario-select label="Mostrar Precios" name="mostrar_precios" col="col-md-6" required>
        <option value="1" {{ $tarifa->mostrar_precios == 1 ? 'selected' : '' }}>Si</option>
        <option value="0" {{ $tarifa->mostrar_precios == 0 ? 'selected' : '' }}>No</option>
    </x-formulario-select>
    <x-formulario-select label="Mostrar Descripción Tarifa Dac" name="mostrar_descripcion_tarifa_dac" col="col-md-6" disabled>
        <option value="1" {{ $tarifa->mostrar_descripcion_tarifa_dac == 1 ? 'selected' : '' }}>Si</option>
        <option value="0" {{ $tarifa->mostrar_descripcion_tarifa_dac == 0 ? 'selected' : '' }}>No</option>
    </x-formulario-select>
    <x-formulario-select label="Mostrar Requisitos Salida Dac" name="mostrar_requisitos_salida_dac" col="col-md-6" disabled>
        <option value="1" {{ $tarifa->mostrar_requisitos_salida_dac == 1 ? 'selected' : '' }}>Si</option>
        <option value="0" {{ $tarifa->mostrar_requisitos_salida_dac == 0 ? 'selected' : '' }}>No</option>
    </x-formulario-select>
    <div class="text-end">
        <x-boton texto="Actualizar" onclick="updateDetallesResidencialPdf({{ $tarifa->id }});"/>
    </div>
</form>
