<form class="row" id="registroForm" autocomplete="off">
    <x-formulario-input label="Nombre" name="nombre" col="col-md-12" type="text" required/>
    <x-formulario-input label="Teléfono" name="telefono" col="col-md-12" type="text" required/>
    <x-formulario-input label="Correo" name="correo" col="col-md-12" type="email"/>
    <x-formulario-input label="Servicio CFE" name="servicio_cfe" col="col-md-12" type="text"/>
    <x-formulario-input label="Instalación prevista" name="instalacion_prevista" col="col-md-12" type="file" accept="image/*"/>
    <x-formulario-select label="Descuento" name="descuento" col="col-md-6" required>
        <option value="1">Activo</option>
        <option value="0">Inactivo</option>
    </x-formulario-select>
    <x-formulario-input label="Fecha Expiración" name="fecha_expiracion" col="col-md-6" type="date" required/>
    <div class="text-end">
        <button onclick="registrar();" class="btn btn-primary">Registrar</button>
    </div>
</form>
