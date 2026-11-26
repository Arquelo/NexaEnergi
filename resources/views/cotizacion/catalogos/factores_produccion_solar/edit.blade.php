<form class="row" id="editForm" autocomplete="off">
    {{-- Nombre del factor solo lectura --}}
    <x-formulario-input label="Factor" name="factor" col="col-md-12" type="text" required
        value="{{ $factor->factor }}" readonly />

    {{-- Solo se puede editar el valor --}}
    <x-formulario-input label="Valor" name="valor" col="col-md-12" type="number" step="any" required
        value="{{ $factor->valor }}" />

    <div class="text-end">
        <x-boton texto="Actualizar" onclick="update({{ $factor->id }});" />
    </div>
</form>
