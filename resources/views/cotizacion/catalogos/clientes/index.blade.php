@extends('templates.navbar')
@section('title', env('APP_NAME') . ' - Tarifas')

@section('content')
    <div class=" container card rounded-3 shadow-lg p-4">
        <div class="row">
            <div class="col-md-12 mb-3">
                <h4>Clientes &nbsp&nbsp<i class="fa-solid fa-users"></i></h4>
            </div>
            <form class="row" id="filterForm">
                <x-filtro-input label="Nombre" name="nombre" col="col-md-6"/>
                <x-filtro-input label="Telefono" name="telefono" col="col-md-6"/>
                <x-filtro-input label="Correo" name="correo" col="col-md-6"/>
                <x-filtro-input label="Servicio Cfe" name="servicio_cfe" col="col-md-6"/>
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
                        <th scope="col">Nombre</th>
                        <th scope="col">Telefono</th>
                        <th scope="col">Correo</th>
                        <th scope="col">Servicio Cfe</th>
                        <th scope="col">Fecha Expiración</th>
                        <th scope="col">Descuento</th>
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
    <script src="{{ asset('js/cotizaciones/catalogos/clientes.js') }}" defer></script>
@endpush
