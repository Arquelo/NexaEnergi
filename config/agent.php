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
        'actualizar_cliente_por_busqueda' => 'Actualizar cliente por búsqueda',
        'eliminar_cliente' => 'Eliminar cliente',
        'eliminar_cliente_por_busqueda' => 'Eliminar cliente por búsqueda',

        'listar_productos' => 'Consultar productos',
        'crear_producto' => 'Registrar producto',
        'obtener_producto' => 'Obtener producto',
        'actualizar_producto' => 'Actualizar producto',
        'actualizar_producto_por_busqueda' => 'Actualizar producto por búsqueda',
        'eliminar_producto' => 'Eliminar producto',
        'eliminar_producto_por_busqueda' => 'Eliminar producto por búsqueda',

        'listar_servicios' => 'Consultar servicios',
        'obtener_servicio' => 'Obtener servicio',

        'listar_tarifas' => 'Consultar tarifas',
        'obtener_tarifa' => 'Obtener tarifa',
        'actualizar_tarifa' => 'Actualizar tarifa',
        'actualizar_tarifa_por_busqueda' => 'Actualizar tarifa por búsqueda',

        'listar_cotizaciones' => 'Consultar cotizaciones',
        'crear_cotizacion' => 'Generar cotización',
        'obtener_cotizacion' => 'Obtener cotización',
        'actualizar_cotizacion' => 'Actualizar cotización',
        'actualizar_cotizacion_por_busqueda' => 'Actualizar cotización por búsqueda',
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
    | Tarifa de referencia para el reporte de rendimiento
    |--------------------------------------------------------------------------
    |
    | USD por 1,000 tokens. Valores de GPT-4.1-mini en Azure OpenAI Global Standard.
    |
    */
    'pricing' => [
        'modelo' => env('AGENT_MODEL_NAME', 'GPT-4.1-mini'),
        'entrada_por_mil' => (float) env('AGENT_PRICE_INPUT_PER_1K', 0.00040),
        'salida_por_mil' => (float) env('AGENT_PRICE_OUTPUT_PER_1K', 0.00160),
    ],

    /*
    | Ruta opcional al OpenAPI de tools. Si está vacía se busca junto al proyecto.
    */
    'instruction_path' => env('AGENT_INSTRUCTION_PATH'),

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
