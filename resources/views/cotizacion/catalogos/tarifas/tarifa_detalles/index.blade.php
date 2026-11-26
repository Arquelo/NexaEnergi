@extends('templates.navbar')
@section('title', env('APP_NAME') . ' - Tarifa Detalles')

@section('content')
    <input hidden id="tarifa_id" name="tarifa_id" value="{{ $tarifa->id }}"/>
    <div class="container card rounded-3 shadow-lg p-4">
        <div class="row">
            <div class="col-md-12 mb-3 d-flex justify-content-between align-items-center">
                <h4 class="m-0">Tarifa Detalles &nbsp;<i class="fa-solid fa-circle-info"></i></h4>
                <a class="btn btn-primary" href="{{ route('cot_cat_tarifas.index') }}"><i
                        class="fa-solid fa-arrow-left-long"></i> Volver</a>
            </div>
            <div class="col-md-12 mb-3">
                <table class="table table-hover table-bordered border-secondary table-allelectric"
                       id="tarifaDetalleTable">
                    <thead class="th-tabla">
                    <tr>
                        <th scope="col">Mes</th>
                        <th scope="col">Consumo Basico</th>
                        <th scope="col">Consumo Intermedio Bajo</th>
                        <th scope="col">Consumo Intermedio Alto</th>
                        <th scope="col">Consumo Excedente</th>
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
    <script src="{{ asset('js/cotizaciones/catalogos/tarifa_detalles.js') }}" defer></script>
@endpush
