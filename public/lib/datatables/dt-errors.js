/** dt-errors.js
 * Manejo global de errores y retries para DataTables
 */

$.fn.dataTable.ext.errMode = 'none';

// Defaults opcionales
$.extend(true, $.fn.dataTable.defaults, {
    processing: true,
    responsive: true,
});

(function attachGlobalDTHandlers() {
    const MAX_RETRIES = 3;

    function retryOrFail(settings, api, msgForUser) {
        settings._dtRetries = (settings._dtRetries || 0);

        if (settings._dtRetries < MAX_RETRIES) {
            settings._dtRetries++;

            const delay = 700;
            setTimeout(() => api.ajax.reload(null, false), delay);
        } else {
            if (window.Swal?.fire) {
                Swal.fire({
                    icon: 'error',
                    title: 'No se pudieron cargar los datos',
                    html: msgForUser || 'El servidor no respondió correctamente. Intenta más tarde.',
                });
            } else {
                alert(msgForUser || 'No se pudieron cargar los datos.');
            }

            settings._dtRetries = 0;
        }
    }

    // A) Errores HTTP como 500, 419, 403, etc.
    $(document).on('xhr.dt', function(e, settings, json, xhr) {
        const api = new $.fn.dataTable.Api(settings);
        const status = xhr ? xhr.status : 0;

        if (status !== 200) {
            if ([401,403,419].includes(status)) {
                const msg = status === 419 ? 'Sesión expirada' : 'Sin permisos';
                retryOrFail(settings, api, msg);
                return;
            }
            retryOrFail(settings, api);
            return;
        }

        // Error lógico enviado por backend (JSON con error)
        if (json && (json.error || json.success === false)) {
            retryOrFail(settings, api, json.message || 'Error en la respuesta del servidor.');
        }
    });
    // Errores detectados por DataTables (JSON inválido, parseo, etc.)
    $(document).on('error.dt', function(e, settings, techNote, message) {
        const api = new $.fn.dataTable.Api(settings);
        const xhr = settings.jqXHR || null;

        if ([401,403,419].includes(xhr?.status)) {
            const msg = xhr.status === 419 ? 'Sesión expirada' : 'Sin permisos';
            retryOrFail(settings, api, msg);
            return;
        }

        retryOrFail(settings, api);
    });

})();
