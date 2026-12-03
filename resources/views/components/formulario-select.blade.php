<div class="{{ $col }} mb-3">
    <label class="label" for="{{ $attributes->get('id', $name) }}">
        {{ $label }}
        @if($required)
            <span class="text-danger">*</span>
        @endif
    </label>

    <div class="nexa-field {{ $icon ? 'nexa-field--icon' : '' }}">
        @if($icon)
            <span class="nexa-field__icon" aria-hidden="true">
                <i class="{{ $icon }}"></i>
            </span>
        @endif
        <select
            name="{{ $name }}"
            id="{{ $attributes->get('id', $name) }}"
            class="form-select border-input nexa-select {{ $icon ? 'nexa-select--icon' : '' }}"
            {{ $required ? 'required' : '' }}
            {{ $attributes }}
        >
            @if($placeholder)
                <option value="">{{ $placeholder }}</option>
            @endif
            {{ $slot }}
        </select>
    </div>
</div>
