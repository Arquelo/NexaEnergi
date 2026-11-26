<div class="row">
    <form class="row" id="registroServicioForm" autocomplete="off">
        <x-formulario-select label="Servicio" name="servicio_id" col="col-md-9" required>
            @forelse($serviciosDisponibles as $servicio)
                <option value="{{ $servicio->id }}">{{ $servicio->servicio }}</option>
            @empty
                <option value="" disabled selected>No hay servicios disponibles</option>
            @endforelse
        </x-formulario-select>
        <div class="col-md-3 mb-3 d-flex align-items-end">
            <button
                type="button"
                class="btn btn-primary w-100"
                onclick="agregarServicio({{ $cotizacion->id }});"
                @disabled($serviciosDisponibles->isEmpty())
            >
                <i class="fa-regular fa-square-plus"></i> Agregar
            </button>
        </div>
    </form>
    <div class="col-md-12 mb-3" style="min-height: 220px;">
        <table class="table table-hover table-bordered border-secondary table-allelectric" id="serviciosCotizacionTable">
            <thead class="th-tabla">
            <tr>
                <th scope="col">Orden</th>
                <th scope="col">Servicio</th>
                <th scope="col">Descripción</th>
                <th scope="col" class="no-export" width="12%">
                    <i class="fa-solid fa-wrench fa-sm"></i>
                </th>
            </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
</div>
