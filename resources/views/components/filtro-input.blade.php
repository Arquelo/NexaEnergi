<div class="{{ $col ?: 'col-6' }} mb-3">
    <label class="label" for="filtro_{{ $name }}">
        {{ $label }}
    </label>

    <input
        id="filtro_{{ $name }}"
        name="{{ $name }}"
        class="form-control border-input"
        placeholder="{{ $placeholder ? $placeholder : $label}}"
        {{ $required ? 'required' : '' }}
    >
</div>
