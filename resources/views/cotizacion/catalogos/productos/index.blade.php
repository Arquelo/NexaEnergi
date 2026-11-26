@extends('templates.navbar')
@section('title', env('APP_NAME') . ' - Productos')

@section('content')
    <div class=" container card rounded-3 shadow-lg p-4">
        <div class="row">
            <div class="col-md-12 mb-3">
                <h4>Productos &nbsp&nbsp<i class="fas fa-box-open"></i></h4>
            </div>
            <form class="row" id="filterForm">
                <x-filtro-input label="Producto" name="producto" col="col-md-4"/>
                <x-filtro-input label="Caracteristicas" name="caracteristicas" col="col-md-4"/>
                <x-filtro-input label="Marca" name="marca" col="col-md-4"/>
                <x-filtro-select label="Categoría" name="categoria_id" col="col-md-4">
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id }}">{{ $categoria->categoria }}</option>
                    @endforeach
                </x-filtro-select>
                <x-filtro-select label="Moneda" name="moneda_id" col="col-md-4">
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id }}">{{ $categoria->categoria }}</option>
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
                        <th scope="col">Producto</th>
                        <th scope="col">Características</th>
                        <th scope="col">Precio Mxn</th>
                        <th scope="col">Precio Usd</th>
                        <th scope="col">Moneda</th>
                        <th scope="col">Marca</th>
                        <th scope="col">Capacidad</th>
                        <th scope="col">Categoria</th>
                        <th scope="col" class="no-export" width="10%"><i class="fa-solid fa-wrench fa-sm"></i></th>
                    </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
        @endsection
        @push('scripts')
            <script src="{{ asset('js/cotizaciones/catalogos/productos.js') }}" defer></script>
    @endpush
