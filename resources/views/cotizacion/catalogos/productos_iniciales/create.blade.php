<form class="row" id="registroForm" autocomplete="off">
    <x-filtro-select label="Producto" name="producto_id" col="col-md-12" required>
        @foreach ($productos as $producto)
            <option value="{{ $producto->id }}">{{ $producto->producto }}</option>
        @endforeach
    </x-filtro-select>
    <x-filtro-select label="Sincroniza con Paneles" name="sincroniza_con_paneles" col="col-md-12" required>
        <option value="1">Sí</option>
        <option value="0">No</option>
    </x-filtro-select>
    <div class="text-end">
        <x-boton texto="Registrar" onclick="registrar();" />
    </div>
</form>
