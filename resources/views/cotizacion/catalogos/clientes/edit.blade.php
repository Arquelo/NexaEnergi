<form class="row" id="editForm" autocomplete="off">
    <x-formulario-input label="Nombre" name="nombre" col="col-md-12" type="text" value="{{ $Cliente->nombre }}"
                        required/>
    <x-formulario-input label="Teléfono" name="telefono" col="col-md-12" type="text" value="{{ $Cliente->telefono }}"
                        required/>
    <x-formulario-input label="Correo" name="correo" col="col-md-12" type="email" value="{{ $Cliente->correo }}"/>
    <x-formulario-input label="Servicio CFE" name="servicio_cfe" col="col-md-12" type="text"
                        value="{{ $Cliente->servicio_cfe }}"/>
    <x-formulario-input label="Instalación prevista" name="instalacion_prevista" col="col-md-12" type="file" accept="image/*"/>
    <x-formulario-select label="Descuento" name="descuento" col="col-md-6" required>
        <option value="1" {{ $Cliente->descuento == 1 ? 'selected' : '' }} >Activo</option>
        <option value="0" {{ $Cliente->descuento == 0 ? 'selected' : '' }}>Inactivo</option>
    </x-formulario-select>
    <x-formulario-input label="Fecha Expiración" name="fecha_expiracion" col="col-md-6" type="date"
                        value="{{ optional($Cliente->fecha_expiracion)->format('Y-m-d') }}" required/>
    <div class="text-end">
        <button onclick="update({{ $Cliente->id }});" class="btn btn-primary">Actualizar</button>
    </div>
</form>
