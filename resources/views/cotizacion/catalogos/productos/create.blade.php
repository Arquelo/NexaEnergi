<form class="row" id="registroForm" autocomplete="off">
    <x-formulario-input label="Producto" name="producto" col="col-md-12" type="text" required/>
    <x-formulario-text-area label="Características" name="caracteristicas" rows="3" col="col-12" required/>
    <x-formulario-input label="Precio Mxn" name="precio_mxn" col="col-md-4" type="number" required/>
    <x-formulario-input label="Precio Usd" name="precio_usd" col="col-md-4" type="number" required/>
    <x-formulario-select label="Moneda" name="moneda_id" required col="col-md-4">
        @foreach($monedas as $moneda)
            <option value="{{ $moneda->id }}">{{ $moneda->moneda }}</option>
        @endforeach
    </x-formulario-select>
    <x-formulario-input label="Descuento %" name="descuento" col="col-md-4" type="number" required/>
    <x-formulario-input label="Marca" name="marca" col="col-md-4" type="text" required/>
    <x-formulario-input label="Capacidad" name="capacidad" col="col-md-4" type="number" required/>
    <x-formulario-select label="Categoria" name="categoria_id" id="form_categoria_id" required col="col-md-4">
        @foreach($categorias as $categoria)
        <option value="{{ $categoria->id }}" data-orden="{{ $categoria->tipoProducto->orden ?? '' }}">{{ $categoria->categoria }}</option>
        @endforeach
    </x-formulario-select>
    <x-formulario-input label="Consumo Bimestral" name="consumo_bimestral" col="col-md-4" type="number" required/>
    <x-formulario-input label="Orden" name="orden" col="col-md-4" id="orden" type="number" required/>
    <x-formulario-input label="Foto" name="foto" col="col-md-12" type="file" required id="foto_input" />
    <div class="text-end">
        <x-boton texto="Registrar" onclick="registrar();"/>
    </div>
</form>


