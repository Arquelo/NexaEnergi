<div class="{{ $col }} mb-3">
    <label class="label" for="{{ $name }}">
        {{ $label }}
        @if($required)
            <span class="text-danger">*</span>
        @endif
    </label>

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        value="{{ $value }}"
        placeholder="{{ $placeholder ? $placeholder : $label }}"
        class="form-control border-input"
        {{ $required ? 'required' : '' }}
        {{ $attributes }}
    >
</div>
