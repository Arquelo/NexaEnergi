<form class="row" id="editForm" autocomplete="off">
    <x-formulario-select label="Producto" name="producto_id" required col="col-md-12" readonly>
        @foreach($productos as $producto)
            <option value="{{ $producto->id }}"
                    data-precio="{{ $producto->precio }}" {{ $producto_cotizado->producto_id == $producto->id ? 'selected' : '' }}>
                {{ $producto->producto }}
            </option>
        @endforeach
    </x-formulario-select>
    <x-formulario-input label="Precio" name="precio_unitario" col="col-md-12" type="number"
                        value="{{ $producto_cotizado->precio_unitario }}" required/>
    <x-formulario-input label="Unidades" name="cantidad" col="col-md-12" type="number"
                        value="{{ $producto_cotizado->cantidad }}" required/>
    <div class="text-end">
        <button onclick="update({{ $producto_cotizado->id }});" class="btn btn-primary">Actualizar</button>
    </div>
</form>
