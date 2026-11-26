<form class="row" id="editForm" autocomplete="off">
    <x-formulario-input label="Nombre" name="nombre" col="col-md-12" required :value="$usuario->nombre"/>
    <x-formulario-input label="Usuario" name="email" col="col-md-12" required :value="$usuario->email"/>
    <x-formulario-input label="Contraseña" name="password" col="col-md-12" type="password" required/>
    <div class="text-end">
        <x-boton texto="Actualizar" onclick="update({{ $usuario->id }});"/>
    </div>
</form>
