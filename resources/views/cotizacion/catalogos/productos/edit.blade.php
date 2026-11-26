<form class="row" id="editForm" autocomplete="off">
    <x-formulario-input label="Producto" name="producto" col="col-md-12" type="text" required
        value="{{ $Producto->producto }}" />
    <x-formulario-text-area label="Características" name="caracteristicas" rows="3" col="col-md-12" required
        value="{{ $Producto->caracteristicas }}" />
    <x-formulario-input label="Precio Mxn" name="precio_mxn" col="col-md-4" type="number" required
        value="{{ $Producto->precio_mxn }}" />
    <x-formulario-input label="Precio Usd" name="precio_usd" col="col-md-4" type="number" required
        value="{{ $Producto->precio_usd }}" />
    <x-formulario-select label="Moneda" name="moneda_id" required col="col-md-4">
        @foreach ($monedas as $moneda)
            <option value="{{ $moneda->id }}" {{ $Producto->moneda_id == $moneda->id ? 'selected' : '' }}>
                {{ $moneda->moneda }}
            </option>
        @endforeach
    </x-formulario-select>
    <x-formulario-input label="Descuento %" name="descuento" col="col-md-4" type="number" required
        value="{{ $Producto->descuento }}" />
    <x-formulario-input label="Marca" name="marca" col="col-md-4" type="text" required
        value="{{ $Producto->marca }}" />
    <x-formulario-input label="Capacidad" name="capacidad" col="col-md-4" type="number" required
        value="{{ $Producto->capacidad }}" />
    <x-formulario-select label="Categoria" name="categoria_id" id="form_categoria_id" required col="col-md-4">
        @foreach ($categorias as $categoria)
            <option value="{{ $categoria->id }}" {{ $Producto->categoria_id == $categoria->id ? 'selected' : '' }}
                data-orden="{{ $categoria->tipoProducto->orden ?? '' }}">
                {{ $categoria->categoria }}
            </option>
        @endforeach
    </x-formulario-select>
    <x-formulario-input label="Consumo Bimestral" name="consumo_bimestral" col="col-md-4" type="number" required
        value="{{ $Producto->consumo_bimestral }}" />
    <x-formulario-input label="Orden" name="orden" id="orden" col="col-md-4" type="number" required
        value="{{ $Producto->orden }}" />
    <x-formulario-input label="Foto" name="foto" col="col-md-12" type="file" id="foto_input" />
    <div class="text-end">
        <x-boton texto="Actualizar" onclick="update({{ $Producto->id }});" />
    </div>
</form>
