<form class="row" id="editForm" autocomplete="off">
    <div class="col-md-12 mb-3">
        <label class="form-label">Mes *</label>
        <input type="text" class="form-control border-input" disabled value="{{ $TarifaDetalle->mes }}">
    </div>
    <div class="col-md-12 mb-3">
        <label class="form-label">Consumo Basico *</label>
        <input type="text" class="form-control border-input" name="consumo_basico"
               value="{{ $TarifaDetalle->consumo_basico }}">
    </div>
    <div class="col-md-12 mb-3">
        <label class="form-label">Consumo Intermedio Bajo *</label>
        <input type="text" class="form-control border-input" name="consumo_intermedio_bajo"
               value="{{ $TarifaDetalle->consumo_intermedio_bajo }}">
    </div>
    <div class="col-md-12 mb-3">
        <label class="form-label">Consumo Intermedio Alto *</label>
        <input type="text" class="form-control border-input" name="consumo_intermedio_alto"
               value="{{ $TarifaDetalle->consumo_intermedio_alto }}">
    </div>
    <div class="col-md-12 mb-3">
        <label class="form-label">Consumo Excedente *</label>
        <input type="text" class="form-control border-input" name="consumo_excedente"
               value="{{ $TarifaDetalle->consumo_excedente }}">
    </div>
    <div class="text-end">
        <button onclick="update({{ $TarifaDetalle->id }});" class="btn btn-primary">Actualizar</button>
    </div>
</form>
