<form class="row" id="editForm" autocomplete="off">
    <div class="col-md-12 mb-3">
        <label class="form-label">Consumo *</label>
        <input type="text" class="form-control border-input" name="consumo" value="{{ $TarifaFueraVerano->consumo }}" required>
    </div>
    <div class="col-md-12 mb-3">
        <label class="form-label">Limite *</label>
        <input type="text" class="form-control border-input" name="limite" value="{{ $TarifaFueraVerano->limite }}" required>
    </div>
    <div class="text-end">
        <button onclick="update({{ $TarifaFueraVerano->id }});" class="btn btn-primary">Actualizar</button>
    </div>
</form>
