@extends('templates.navbar')
@section('title', env('APP_NAME') . ' - Categorías')

@section('content')
    <div class=" container card rounded-3 shadow-lg p-4">
        <div class="row">
            <div class="col-md-12 mb-3">
                <h4>Productos De La Cotización &nbsp&nbsp<i class="fa-solid fa-solar-panel"></i></h4>
                <input hidden value="{{ session('cotizacion_id') }}" id="cotizacion_id" >
            </div>
            <form class="row" id="filterForm">
                <x-filtro-input label="Producto" name="producto" col="col-md-4"/>
                <x-filtro-select label="Categoria" name="categoria_id" col="col-md-4">
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id }}">{{ $categoria->categoria }}</option>
                    @endforeach
                </x-filtro-select>
            </form>
            <div class="col-md-12 mb-3 text-end">
                <x-boton texto="Recalcular" id="recalcularBtn" icon="fa-solid fa-calculator"/>
                <x-boton texto="Buscar" id="buscarBtn" icon="fa-solid fa-magnifying-glass"/>
                <x-boton texto="Limpiar" id="limpiarBtn" icon="fa-solid fa-broom"/>
                <x-boton texto="Nuevo" id="nuevoBtn" icon="fa-regular fa-square-plus"/>
            </div>
            <div class="col-md-12 mb-3">
                <table class="table table-hover table-bordered border-secondary table-allelectric" id="catalogoTable">
                    <thead class="th-tabla">
                    <tr>
                        <th scope="col">Producto</th>
                        <th scope="col">Descripción</th>
                        <th scope="col">Unidades</th>
                        <th scope="col">Tipo</th>
                        <th scope="col">Precio Unitario</th>
                        <th scope="col">Precio Total</th>
                        <th scope="col" class="no-export" width="15%"><i class="fa-solid fa-wrench fa-sm"></i></th>
                    </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="{{ asset('js/cotizaciones/editar_cotizacion.js') }}" defer></script>
@endpush
