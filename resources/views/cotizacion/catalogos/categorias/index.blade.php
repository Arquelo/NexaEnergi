@extends('templates.navbar')
@section('title', env('APP_NAME') . ' - Categorías')

@section('content')
    <div class=" container card rounded-3 shadow-lg p-4">
        <div class="row">
            <div class="col-md-12 mb-3">
                <h4>Categorías &nbsp&nbsp<i class="fa-solid fa-layer-group"></i></h4>
            </div>
            <form class="row" id="filterForm">
                <x-filtro-input label="Categoría" name="categoria" col="col-md-4"/>
                <x-filtro-select label="Tipo" name="tipo_producto_id" col="col-md-4">
                    @foreach($tipos as $tipo)
                        <option value="{{ $tipo->id }}">{{ $tipo->tipo_producto }}</option>
                    @endforeach
                </x-filtro-select>
            </form>
            <div class="col-md-12 mb-3 text-end">
                <x-boton texto="Buscar" id="buscarBtn" icon="fa-solid fa-magnifying-glass"/>
                <x-boton texto="Limpiar" id="limpiarBtn" icon="fa-solid fa-broom"/>
                <x-boton texto="Nuevo" id="nuevoBtn" icon="fa-regular fa-square-plus"/>
            </div>
            <div class="col-md-12 mb-3">
                <table class="table table-hover table-bordered border-secondary table-allelectric" id="catalogoTable">
                    <thead class="th-tabla">
                    <tr>
                        <th scope="col">Categoria</th>
                        <th scope="col">Tipo</th>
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
    <script src="{{ asset('js/cotizaciones/catalogos/categorias.js') }}" defer></script>
@endpush
