<form class="row" id="editForm" autocomplete="off">
    <x-formulario-input label="Región" name="region" col="col-md-12" disabled
                        :value="$TarifaInformacionDac->region"/>
    <x-formulario-input label="Cargo Mensual" name="cargo_mensual" col="col-md-12" type="number" required
                        :value="$TarifaInformacionDac->cargo_mensual"/>
    <x-formulario-input label="Cargo Energía" name="cargo_energia" col="col-md-12" type="number" required
                        :value="$TarifaInformacionDac->cargo_energia"/>
    <div class="text-end">
        <x-boton texto="Actualizar" onclick="update({{ $TarifaInformacionDac->id }});"/>
    </div>
</form>
