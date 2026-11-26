@extends('templates.navbar')
@section('title', env('APP_NAME') . ' - Servicios')

@section('content')
    <div class=" container card rounded-3 shadow-lg p-4">
        <div class="row">
            <div class="col-md-12 mb-3">
                <h4>Servicios &nbsp;&nbsp;<i class="fa-solid fa-screwdriver-wrench"></i></h4>
            </div>
            <form class="row" id="filterForm">
                <x-filtro-input label="Servicio" name="servicio" col="col-md-6"/>
                <x-filtro-input label="Descripción" name="descripcion" col="col-md-6"/>
            </form>
            <div class="col-md-12 mb-3 text-end">
                <x-boton texto="Buscar" id="buscarBtn" icon="fa-solid fa-magnifying-glass"/>
                <x-boton texto="Limpiar" id="limpiarBtn" icon="fa-solid fa-broom"/>
            </div>
            <div class="col-md-12 mb-3">
                <table class="table table-hover table-bordered border-secondary table-allelectric" id="catalogoTable">
                    <thead class="th-tabla">
                    <tr>
                        <th scope="col">Orden</th>
                        <th scope="col">Servicio</th>
                        <th scope="col">Descripción</th>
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
    <script src="{{ asset('js/cotizaciones/catalogos/servicios.js') }}" defer></script>
@endpush
