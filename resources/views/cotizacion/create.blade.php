<form class="row" id="registroForm" autocomplete="off">
    <x-formulario-select label="Producto" name="producto_id" col="col-md-12" required>
        @foreach($productos as $producto)
            <option value="{{ $producto->id }}" data-precio="{{ $producto->precio }}">
                {{ $producto->producto }}
            </option>
        @endforeach
    </x-formulario-select>
    <x-formulario-input label="Precio" name="precio_unitario" col="col-md-12" type="number" required/>
    <x-formulario-input label="Unidades" name="cantidad" col="col-md-12" type="number" required/>
    <div class="text-end">
        <x-boton texto="Registrar" onclick="registrar({{ $cotizacion->id }});"/>
    </div>
</form>
