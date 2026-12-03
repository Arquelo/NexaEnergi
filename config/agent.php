<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Prefijo de herramientas Azure / OpenAPI
    |--------------------------------------------------------------------------
    |
    | Azure suele devolver nombres como NexaEnergi_Tools_saludar_usuario.
    | Este prefijo permite mapearlos a las claves amigables de tools.
    |
    */
    'tool_prefix' => env('AGENT_TOOL_PREFIX', 'NexaEnergi_Tools_'),

    /*
    |--------------------------------------------------------------------------
    | Etiquetas amigables de herramientas
    |--------------------------------------------------------------------------
    |
    | Clave = operationId del OpenAPI (sin prefijo).
    | Valor = texto visible en el chat / reportes.
    |
    */
    'tools' => [

        'saludar_usuario' => 'Saludar al usuario',

        'listar_clientes' => 'Consultar clientes',
        'crear_cliente' => 'Registrar nuevo cliente',
        'obtener_cliente' => 'Obtener cliente',
        'actualizar_cliente' => 'Actualizar cliente',
        'eliminar_cliente' => 'Eliminar cliente',

        'listar_productos' => 'Consultar productos',
        'crear_producto' => 'Registrar producto',
        'obtener_producto' => 'Obtener producto',
        'actualizar_producto' => 'Actualizar producto',
        'eliminar_producto' => 'Eliminar producto',

        'listar_servicios' => 'Consultar servicios',
        'obtener_servicio' => 'Obtener servicio',

        'listar_tarifas' => 'Consultar tarifas',
        'obtener_tarifa' => 'Obtener tarifa',
        'actualizar_tarifa' => 'Actualizar tarifa',

        'listar_cotizaciones' => 'Consultar cotizaciones',
        'crear_cotizacion' => 'Generar cotización',
        'obtener_cotizacion' => 'Obtener cotización',
        'actualizar_cotizacion' => 'Actualizar cotización',
        'registrar_panel_cotizacion' => 'Registrar panel en cotización',
        'registrar_inversor_cotizacion' => 'Registrar inversor en cotización',
        'finalizar_cotizacion' => 'Finalizar cotización',
        'generar_pdf_cotizacion' => 'Generar PDF',
        'enviar_correo_cotizacion' => 'Enviar correo electrónico',

        'iniciar_cierre_cotizacion' => 'Workflow: cerrar cotización (PDF + correo)',
        'obtener_estado_workflow' => 'Consultar estado del workflow',

    ],

    /*
    |--------------------------------------------------------------------------
    | Claves sensibles a redactar en args/resultados
    |--------------------------------------------------------------------------
    */
    'sensitive_keys' => [
        'password',
        'token',
        'secret',
        'authorization',
        'client_secret',
        'api_key',
        'access_token',
        'refresh_token',
    ],

];
