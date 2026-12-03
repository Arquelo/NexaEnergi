<div class="{{ $col }} mb-3">
    <label class="label" for="{{ $name }}">
        {{ $label }}
        @if($required)
            <span class="text-danger">*</span>
        @endif
    </label>

    <div class="nexa-field {{ $icon ? 'nexa-field--icon nexa-field--textarea' : '' }}">
        @if($icon)
            <span class="nexa-field__icon" aria-hidden="true">
                <i class="{{ $icon }}"></i>
            </span>
        @endif
        <textarea
            name="{{ $name }}"
            id="{{ $name }}"
            rows="{{ $rows ?? 2 }}"
            placeholder="{{ $placeholder ? $placeholder : $label }}"
            class="form-control border-input nexa-input"
            {{ $required ? 'required' : '' }}
            {{ $attributes }}
        >{{ $value }}</textarea>
    </div>
</div>
