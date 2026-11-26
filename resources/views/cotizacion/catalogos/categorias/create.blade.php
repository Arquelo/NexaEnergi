<form class="row" id="registroForm" autocomplete="off">
    <x-formulario-select label="Tipo de Producto" name="tipo_producto_id" required col="col-md-12">
        @foreach($tipo_productos as $tipo)
            <option value="{{ $tipo->id }}">{{ $tipo->tipo_producto }}</option>
        @endforeach
    </x-formulario-select>
    <x-formulario-input label="Categoria" name="categoria" col="col-md-12" required/>
    <div class="text-end">
        <x-boton texto="Registrar" onclick="registrar();"/>
    </div>
</form>
