<form class="row" id="registroForm" autocomplete="off">
    <x-formulario-input label="Nombre" name="nombre" col="col-md-12" required/>
    <x-formulario-input label="Usuario" name="email" col="col-md-12" required/>
    <x-formulario-input label="Contraseña" name="password" col="col-md-12" type="password" required/>
    <div class="text-end">
        <x-boton texto="Registrar" onclick="registrar();"/>
    </div>
</form>
