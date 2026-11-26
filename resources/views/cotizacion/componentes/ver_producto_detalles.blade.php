<div class="row">
    <x-formulario-input label="Producto" name="producto" col="col-md-12" type="text" :value="$Producto['producto']" disabled/>
    <x-formulario-text-area label="Características" name="caracteristicas" rows="2" col="col-12" :value="$Producto['caracteristicas']" disabled/>
    <x-formulario-input label="Precio Mxn" name="precio_mxn" col="col-md-4" type="text" :value="$Producto['precio_mxn']" disabled/>
    <x-formulario-input label="Precio Usd" name="precio_usd" col="col-md-4" type="text" :value="$Producto['precio_usd']" disabled/>
    <x-formulario-input label="Moneda" name="moneda_id" col="col-md-4" type="text" :value="$Producto['moneda']" disabled/>
    <x-formulario-input label="Descuento %" name="descuento" col="col-md-4" type="text" :value="$Producto['descuento']" disabled/>
    <x-formulario-input label="Marca" name="marca" col="col-md-4" type="text" :value="$Producto['marca']" disabled/>
    <x-formulario-input label="Capacidad" name="capacidad" col="col-md-4" type="text" :value="$Producto['capacidad']" disabled/>
    <x-formulario-input label="Categoria" name="categoria_id" col="col-md-6" type="text" :value="$Producto['categoria']" disabled/>
    <x-formulario-input label="Consumo Bimestral" name="consumo_bimestral" col="col-md-6" type="text" :value="$Producto['consumo_bimestral']" disabled/>
    <div class="col-md-12 mb-3">
        <label class="form-label">Foto</label>
        <img class="ms-5 me-3" src="{{ $Producto['foto'] }}" width="50px" alt="Foto del producto">
    </div>
</div>
