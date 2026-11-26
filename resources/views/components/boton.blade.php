@php
    $btnClass = $outline
        ? "btn btn-outline-$color"
        : "btn btn-$color";

    if ($size) {
        $btnClass .= " btn-$size";
    }

    if ($class) {
        $btnClass .= " $class";
    }
@endphp

<button id="{{ $id }}" class="{{ $btnClass }}"{{ $attributes }}>
    {{ $texto }}
    @if($icon)
        &nbsp&nbsp<i class="{{ $icon }} fa-sm"></i>
    @endif
</button>
