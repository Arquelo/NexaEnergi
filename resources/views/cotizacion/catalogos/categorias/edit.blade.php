<form class="row" id="editForm" autocomplete="off">
    <x-formulario-select label="Tipo de Producto" name="tipo_producto_id" required col="col-md-12">
        @foreach($tipo_productos as $tipo)
            <option value="{{ $tipo->id }}" {{ $tipo->id == $Categoría->tipo_producto_id ? 'selected' : '' }}>
                {{ $tipo->tipo_producto }}
            </option>
        @endforeach
    </x-formulario-select>
    <x-formulario-input label="Categoria" name="categoria" col="col-md-12" required  :value="$Categoría->categoria"/>
    <div class="text-end">
        <x-boton texto="Actualizar" onclick="update({{ $Categoría->id }});"/>
    </div>
</form>
