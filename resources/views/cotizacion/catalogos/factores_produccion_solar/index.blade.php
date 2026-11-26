@extends('templates.navbar')
@section('title', env('APP_NAME') . ' - Factores Producción Solar')

@section('content')
    <div class=" container card rounded-3 shadow-lg p-4">
        <div class="row">
            <div class="col-md-12 mb-3">
                <h4>Factores de Producción Solar &nbsp;&nbsp;<i class="fas fa-sun"></i></h4>
            </div>
            <div class="col-md-12 mb-3">
                <table class="table table-hover table-bordered border-secondary table-allelectric" id="catalogoTable">
                    <thead class="th-tabla">
                        <tr>
                            <th scope="col">Factor</th>
                            <th scope="col">Valor</th>
                            <th scope="col" class="no-export" width="10%">
                                <i class="fa-solid fa-wrench fa-sm"></i>
                            </th>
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
    <script src="{{ asset('js/cotizaciones/catalogos/factores_produccion_solar.js') }}" defer></script>
@endpush
