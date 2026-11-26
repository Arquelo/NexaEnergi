<form class="row" id="editForm" autocomplete="off">
    <x-formulario-input label="Descripción de Siglas" name="descripcion_siglas" col="col-md-6" type="text"
                        value="{{ $tarifa->descripcion_siglas }}" required/>
    <x-formulario-input label="Limite Demanda Kw" name="limite_demanda_kw" col="col-md-6" type="number"
                        value="{{ $tarifa->limite_demanda_kw }}" required/>
    <x-formulario-select label="Mostrar Mensaje Promocional" name="mostrar_mensaje_promocional" col="col-md-6" required>
        <option value="1" {{ $tarifa->mostrar_mensaje_promocional == 1 ? 'selected' : '' }}>Si</option>
        <option value="0" {{ $tarifa->mostrar_mensaje_promocional == 0 ? 'selected' : '' }}>No</option>
    </x-formulario-select>
    <x-formulario-select label="Mostrar Demanda Poca Tension" name="mostrar_demanda_poca_tension" col="col-md-6"
                         required>
        <option value="1" {{ $tarifa->mostrar_demanda_poca_tension == 1 ? 'selected' : '' }}>Si</option>
        <option value="0" {{ $tarifa->mostrar_demanda_poca_tension == 0 ? 'selected' : '' }}>No</option>
    </x-formulario-select>
    <x-formulario-select label="Mostrar Demanda Media Tension" name="mostrar_demanda_media_tension" col="col-md-6"
                         required>
        <option value="1" {{ $tarifa->mostrar_demanda_media_tension == 1 ? 'selected' : '' }}>Si</option>
        <option value="0" {{ $tarifa->mostrar_demanda_media_tension == 0 ? 'selected' : '' }}>No</option>
    </x-formulario-select>
    <x-formulario-select label="Mostrar Demanda Alta Tension" name="mostrar_demanda_alta_tension" col="col-md-6"
                         required>
        <option value="1" {{ $tarifa->mostrar_demanda_alta_tension == 1 ? 'selected' : '' }}>Si</option>
        <option value="0" {{ $tarifa->mostrar_demanda_alta_tension == 0 ? 'selected' : '' }}>No</option>
    </x-formulario-select>
    <div class="text-end">
        <x-boton texto="Actualizar" onclick="updateDetallesEmpresarialPdf({{ $tarifa->id }});"/>
    </div>
</form>
