@extends('templates.navbar')
@section('title', env('APP_NAME') . ' - Tarifas')

@section('content')
    <div class=" container card rounded-3 shadow-lg p-4">
        <div class="row">
            <div class="col-md-12 mb-3">
                <h4>Tarifas &nbsp&nbsp<i class="fa-solid fa-tags"></i></h4>
            </div>
            <form class="row" id="filterForm">
                <x-filtro-input label="Tarifa" name="tarifa" col="col-md-4"/>
                <x-filtro-select label="Tipo" name="tipo_tarifa_id" col="col-md-4">
                    @foreach($tipos as $tipo)
                        <option value="{{ $tipo->id }}">{{ $tipo->tipo_tarifa }}</option>
                    @endforeach
                </x-filtro-select>
            </form>
            <div class="col-md-12 mb-3 text-end">
                <button class="btn me-2 btn-primary" id="buscarBtn">Buscar &nbsp&nbsp<i
                        class="fa-solid fa-magnifying-glass fa-sm"></i></button>
                <button class="btn me-2 btn-primary" id="limpiarBtn">Limpiar &nbsp&nbsp<i
                        class="fa-solid fa-broom fa-sm"></i></button>
                <button class="btn btn-primary" id="nuevoBtn">Nuevo &nbsp&nbsp<i
                        class="fa-regular fa-square-plus fa-sm"></i></button>
            </div>
            <div class="col-md-12 mb-3">
                <table class="table table-hover table-bordered border-secondary table-allelectric" id="catalogoTable">
                    <thead class="th-tabla">
                    <tr>
                        <th scope="col">Tarifa</th>
                        <th scope="col">Costo</th>
                        <th scope="col">Pago Bimestral</th>
                        <th scope="col">Pago Anual</th>
                        <th scope="col">Tipo</th>
                        <th scope="col" class="no-export" width="25%"><i class="fa-solid fa-wrench fa-sm"></i></th>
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
    <script src="{{ asset('js/cotizaciones/catalogos/tarifas.js') }}" defer></script>
@endpush
