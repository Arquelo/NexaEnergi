<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @routes

    <style>
        @font-face {
            font-family: "Book";
            src: url("{{ asset('fonts/Biennale Book.otf') }}") format("opentype");
        }

        @font-face {
            font-family: "Semi";
            src: url("{{ asset('fonts/Biennale SemiBold.otf') }}") format("opentype");
        }
    </style>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('lib/bootstrap/index.css') }}">
    <link rel="stylesheet" href="{{ asset('lib/datatables/dataTables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('lib/datatables/responsive.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/general.css') }}">
    <link rel="stylesheet" href="{{ asset('css/normalize.css') }}">
    <link rel="stylesheet" href="{{ asset('css/page_login.css') }}">
    <link rel="stylesheet" href="{{ asset('css/page_paneles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/page_productos.css') }}">
    <link href="https://fonts.cdnfonts.com/css/aileron" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    {{-- Tokens y componentes NexaEnergi al final del CSS base para ganar a aliases legacy --}}
    <link rel="stylesheet" href="{{ asset('css/nexaenergi-tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/nexaenergi-components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/nexaenergi-app.css') }}">
    @stack('styles')
    <title>@yield('title')</title>
    <meta name="application-name" content="{{ config('app.name', 'NexaEnergi') }}">
    <meta name="description" content="NexaEnergi — Tecnología solar inteligente para un futuro sostenible.">
    <meta id='csrf' name='csrf-token' content='{{ csrf_token() }}'>
    <link rel="icon" href="{{ asset('assets/branding/favicon.png') }}" type="image/png">
    <link rel="shortcut icon" href="{{ asset('assets/branding/favicon.png') }}" type="image/png">
</head>
<body style="background-color: var(--ne-light);">
@yield('body')
@include('templates.modal')
<script src="{{ asset('lib/jquery/index.js') }}"></script>
<script src="{{ asset('lib/sweetalert/index.js') }}"></script>
<script src="{{ asset('lib/bootstrap/index.js') }}"></script>
<script src="{{ asset('lib/datatables/dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables/responsive.min.js') }}"></script>
<script src="{{ asset('js/alert.js') }}"></script>
<script src="{{ asset('/lib/currency/currency.js') }}"></script>
{{--<script src="{{ asset('/lib/select2/select2.min.js') }}"></script>--}}
{{--<script src="{{ asset('/lib/select2/select2.min.css') }}"></script>--}}
{{--<script src="{{ asset('/lib/select2/select2-bs5.min.css') }}"></script>--}}

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    const langFile = "{{ asset('lib/datatables/Spanish.json') }}";
</script>
</body>
<script>
    const setMethodHeaders = (method, body = []) => {
        switch (method) {
            case 'POST':
                return {
                    method,
                    body,
                    headers: {
                        'X-CSRF-TOKEN': $('#csrf').attr('content'),
                        Accept: 'application/json'
                    }
                }
                break;
            case 'PUT':
                return {
                    method,
                    body: JSON.stringify(Object.fromEntries(body)),
                    headers: {
                        'X-CSRF-TOKEN': $('#csrf').attr('content'),
                        Accept: 'application/json',
                        'Content-Type': 'application/json'
                    }
                }
                break;
            case 'DELETE':
                return {
                    method,
                    headers: {
                        'X-CSRF-TOKEN': $('#csrf').attr('content'),
                        Accept: 'application/json'
                    }
                }
        }
    }
</script>

<script src="{{ asset('lib/datatables/dt-errors.js') }}"></script>

@stack('scripts')

</html>
