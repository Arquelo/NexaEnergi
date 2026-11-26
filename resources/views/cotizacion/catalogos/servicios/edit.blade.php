<form class="row" id="editForm" autocomplete="off">
    <x-formulario-input label="Servicio" name="servicio" col="col-md-12" type="text"
                        value="{{ $Servicio->servicio }}" required/>
    <x-formulario-text-area label="Descripción" name="descripcion" rows="3" col="col-md-12"
                            :value="$Servicio->descripcion" required/>
    <x-formulario-input label="Orden" name="orden" col="col-md-6" type="number"
                        value="{{ $Servicio->orden }}" required/>
    <x-formulario-input label="Imagen" name="imagen" col="col-md-6" type="file" accept="image/*"/>
    <div class="text-end">
        <button onclick="update({{ $Servicio->id }});" class="btn btn-primary">Actualizar</button>
    </div>
</form>
