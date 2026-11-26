@extends('templates.navbar')
@section('title', env('APP_NAME') . ' - Categorías')

@section('content')
    <div class=" container card rounded-3 shadow-lg p-4">
        <div class="row">
            <div class="col-md-12 mb-3">
                <h4>Productos Iniciales &nbsp&nbsp<i class="fa-solid fa-cart-shopping"></i></h4>
            </div>
            <div class="col-md-12 mb-3 text-end">
                <x-boton texto="Nuevo" id="nuevoBtn" icon="fa-regular fa-square-plus" />
            </div>
            <div class="col-md-12 mb-3">
                <table class="table table-hover table-bordered border-secondary table-allelectric" id="catalogoTable">
                    <thead class="th-tabla">
                        <tr>
                            <th scope="col">Producto</th>
                            <th scope="col">Precio Mxn</th>
                            <th scope="col">Categoria</th>
                            <th scope="col">Sincronizado con Paneles</th>
                            <th scope="col" class="no-export" width="15%"><i class="fa-solid fa-wrench fa-sm"></i>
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
    <script src="{{ asset('js/cotizaciones/catalogos/productos_iniciales.js') }}" defer></script>
@endpush
