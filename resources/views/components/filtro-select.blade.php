<div class="{{ $col }} mb-3">
    <label class="label" for="filtro_{{ $name }}">
        {{ $label }}
    </label>
    <select
        id="filtro_{{ $name }}"
        name="{{ $name }}"
        class="form-select border-input"
    >
        <option value="">{{ $placeholder ? $placeholder : 'Selección una opción...' }}</option>
        {{ $slot }}
    </select>
</div>
