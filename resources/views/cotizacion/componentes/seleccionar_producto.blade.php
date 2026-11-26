<div class="card shadow-sm">
    <div class="d-flex justify-content-center align-items-center p-1" style="height: 180px; ">
        @if($producto->foto)
            <img src="{{ asset('storage/' . $producto['foto']) }}"
                 alt="{{ $producto['producto'] }}"
                 style="max-height: 100%; max-width: 100%; object-fit: contain;">
        @else
            <i class="fas fa-image-slash fa-4x text-muted"></i>
        @endif
    </div>
    <div class="card-body">
        <h5 class="card-title">{{ $producto['producto'] }}</h5>
        <p class="fw-bold">
            Precio: <br>
            @if($producto['descuento_activo'] && $producto['descuento'] !== 0)
                <span style="text-decoration: line-through; color: #777;">
            ${{ number_format($producto['precio_actual'], 2) }} {{ $producto['moneda']['moneda'] }}
        </span>
                <br>
                <span>
            ${{ number_format($producto['precio_final'], 2) }} {{ $producto['moneda']['moneda'] }}
        </span>
                <span style="
            background-color: #000f4c;
            color: white;
            padding: 3px 8px;
            border-radius: 8px;
            font-weight: bold;
            display: inline-block;
            margin-left: 4px;">
            {{ $producto['descuento'] }}% descuento
        </span>
            @else
                ${{ number_format($producto['precio_actual'], 2) }} {{ $producto['moneda']['moneda'] }}
            @endif
        </p>
        <p class="fw-bold">Marca: {{ $producto['marca'] }} </p>
        <p class="fw-bold">Capacidad: {{ $producto['capacidad'] }} W </p>
        <p class="fw-bold">Consumo Bimestral: {{ $producto['consumo_bimestral'] }} </p>
        <button onclick="verProductoDetalles({{ $producto['id'] }});" class="btn btn-primary"><i
                class="fa-solid fa-circle-info"></i></button>
        <button class="btn btn-primary seleccionar-producto" data-id="{{ $producto['id'] }}">Seleccionar</button>
    </div>
</div>
