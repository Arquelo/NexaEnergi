/** dt-export.js
 * Exportación global de DataTables a Excel con SweetAlert2
 */

function swalLoadingOpen(title = 'Exportando…', html = 'Preparando datos…') {
    if (window.Swal?.fire) {
        Swal.fire({
            title,
            html,
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => Swal.showLoading(),
        });
    }
}

function swalLoadingUpdate(html) {
    if (window.Swal?.update) Swal.update({ html });
}

function swalLoadingClose() {
    if (window.Swal?.close) Swal.close();
}

function swalError(msg = 'No se pudo exportar.') {
    if (window.Swal?.fire) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: msg
        });
    }
}

function swalSuccess(msg = 'Archivo generado') {
    if (window.Swal?.mixin) {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            timer: 1800,
        });
        Toast.fire({ icon: 'success', title: msg });
    } else {
        Swal.fire({ icon: 'success', title: msg });
    }
}

async function exportDTAsExcel({
                                   tableId,
                                   dt,
                                   filename = null,
                                   routeName = "exports.table",
                                   exclude = {
                                       byIndex: [],
                                       byTitle: [],
                                       byHeaderSelector: ".no-export,[data-export='0']",
                                       byDataSrcNull: true,
                                       includeHidden: false
                                   },
                               }) {
    try {
        swalLoadingOpen('Exportando…', 'Preparando datos…');

        const $table = $("#" + tableId);
        const csrf = $("#csrf").attr("content");

        let colIdx = dt.columns(exclude.includeHidden ? undefined : ":visible")
            .indexes().toArray();

        const excludeSet = new Set(exclude.byIndex || []);

        colIdx = colIdx.filter(c => {
            const $header = $(dt.column(c).header());
            const title = $header.text().trim();

            if (exclude.byHeaderSelector && $header.is(exclude.byHeaderSelector)) return false;
            if (exclude.byTitle.some(re => re.test(title))) return false;
            if (excludeSet.has(c)) return false;
            if (exclude.byDataSrcNull && dt.column(c).dataSrc() === null) return false;

            return true;
        });

        // Headers y filas
        const headers = colIdx.map(c => $(dt.column(c).header()).text().trim());
        const rows = dt.rows({ search: "applied", order: "applied" })
            .indexes()
            .toArray()
            .map(r => colIdx.map(c => dt.cell(r,c).render("display")));

        // Footer
        let footer = [];
        if ($table.find("tfoot").length) {
            const tds = $table.find("tfoot tr:first").children().toArray();
            footer = colIdx.map(c => $(tds[c]).text().trim());
        }

        const payload = {
            meta: {
                table_id: tableId,
                title: document.title || tableId,
                generated_at: new Date().toISOString(),
                source_url: window.location.href,
                filename
            },
            headers,
            rows,
            footer
        };

        swalLoadingUpdate('Enviando solicitud…');

        const url = route(routeName);
        const res = await fetch(url, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": csrf,
                "Accept": "application/octet-stream",
                "Content-Type": "application/json"
            },
            body: JSON.stringify(payload)
        });

        if (!res.ok) {
            const errText = await res.text();
            swalLoadingClose();
            swalError(errText);
            return false;
        }

        swalLoadingUpdate('Generando archivo…');
        const blob = await res.blob();

        swalLoadingUpdate('Descargando…');

        const a = document.createElement("a");
        const dlName = filename || `${tableId}-${new Date().toISOString().slice(0,10)}.xlsx`;
        a.href = URL.createObjectURL(blob);
        a.download = dlName;
        document.body.appendChild(a);
        a.click();
        a.remove();

        setTimeout(() => {
            swalLoadingClose();
            swalSuccess();
        }, 200);

        return true;

    } catch (err) {
        swalLoadingClose();
        swalError(err.message || 'No se pudo exportar.');
        return false;
    }
}

// Helpers
function parseBool(v) {
    return v === true || v === 1 || v === '1' || String(v).toLowerCase() === 'true';
}

function parseIndexList(s) {
    return s ? String(s).split(',').map(x => parseInt(x.trim())).filter(Number.isFinite) : [];
}

function parseRegexList(s) {
    return s ? String(s).split('|').map(p => new RegExp(p.trim(),'i')) : [];
}

// Auto-setup para cualquier DataTable que tenga export:true
(function setupGlobalExporter() {
    $(document).on('init.dt', function(e, settings) {
        const api = new $.fn.dataTable.Api(settings);
        const o = settings.oInit || {};
        const tableId = settings.sTableId;

        if (!tableId) return;

        const exporterOpt = o.exporter || {};
        const enabled = (o.export === true) || (exporterOpt.enabled === true);
        if (!enabled) return;

        const $table = $('#' + tableId);

        const attr = {
            button: $table.attr('data-export-button'),
            routeName: $table.attr('data-export-route'),
            filename: $table.attr('data-export-filename'),
            includeHidden: parseBool($table.attr('data-export-include-hidden')),
            excludeIndex: parseIndexList($table.attr('data-export-exclude-index')),
            excludeTitle: parseRegexList($table.attr('data-export-exclude-title')),
            headerSelector: $table.attr('data-export-header-selector'),
        };

        const merged = {
            button: exporterOpt.button ?? attr.button ?? "#exportBtn",
            routeName: exporterOpt.routeName ?? attr.routeName ?? "exports.table",
            filename: exporterOpt.filename ?? attr.filename ?? null,
            exclude: {
                byIndex: exporterOpt.exclude?.byIndex ?? attr.excludeIndex ?? [],
                byTitle: exporterOpt.exclude?.byTitle ?? attr.excludeTitle ?? [],
                byHeaderSelector: exporterOpt.exclude?.byHeaderSelector ?? attr.headerSelector ?? ".no-export,[data-export='0']",
                byDataSrcNull: exporterOpt.exclude?.byDataSrcNull ?? true,
                includeHidden: exporterOpt.exclude?.includeHidden ?? attr.includeHidden ?? false,
            }
        };

        const btnSel = merged.button.startsWith('#') || merged.button.startsWith('.')
            ? merged.button
            : ('#' + merged.button);

        $(document).off('click.dt-export.' + tableId, btnSel)
            .on('click.dt-export.' + tableId, btnSel, function() {
                exportDTAsExcel({
                    tableId,
                    dt: api,
                    filename: merged.filename,
                    routeName: merged.routeName,
                    exclude: merged.exclude,
                });
            });
    });
})();
