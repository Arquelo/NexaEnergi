<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <style>
        /* Fondo gris del correo */
        body {
            margin: 0;
            padding: 0;
            background-color: #151515;
            font-family: Arial, Helvetica, sans-serif;
        }

        /* Contenedor principal centrado */
        .email-container {
            width: 100%;
            padding: 40px 0;
            text-align: center;
        }

        /* Card blanca */
        .card {
            background-color: #ffffff;
            width: 90%;
            max-width: 450px;
            margin: 0 auto;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
        }

        /* Títulos */
        .title-main {
            font-size: 26px;
            font-weight: bold;
            color: #3584a8;
            margin-top: 15px;
            margin-bottom: 5px;
        }

        .title-sub {
            font-size: 16px;
            color: #666666;
            opacity: .7;
            margin-bottom: 25px;
        }

        /* Labels tipo Bootstrap */
        .label {
            font-weight: bold;
            color: #555555;
            display: block;
            text-align: left;
            margin-bottom: 8px;
            margin-top: 15px;
            font-size: 14px;
        }

        /* Botón estilo Bootstrap */
        .btn-primary {
            background-color: #3584a8;
            color: white !important;
            padding: 12px 20px;
            border-radius: 6px;
            text-decoration: none;
            display: block;
            width: 100%;
            margin-top: 25px;
            font-size: 15px;
            font-weight: bold;
        }

        .logo {
            width: 80px;
            margin-bottom: 10px;
        }
    </style>

</head>
<body>

<div class="email-container">
    <div class="card">

        <!-- LOGO -->
        <img class="logo" src="{{ asset('images/logo.png') }}" alt="Logo">

        <!-- Títulos -->
        <div class="title-main">Equipo AllElectric</div>
        <div class="title-sub">Gracias por usar nuestro cotizador en linea. Puedes encontrar tu cotización en el archivo adjunto Cotización.</div>

        <!-- Labels -->
        <div class="label">Nombre del cliente: {{ $cliente->nombre }}</div>
        <div class="label">Folio: {{ $cotizacion->numero_servicio }}</div>
        <div class="label">Fecha de creación: {{ $cotizacion->fecha_inicial }}</div>
        <div class="label">Fecha de vigencia: {{ $cotizacion->fecha_final }}</div>
    </div>
</div>

</body>
</html>
