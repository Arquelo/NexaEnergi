let catalogoDT;
let serviciosDT;

document.addEventListener("DOMContentLoaded", async () => {
    initCotizacionTable();
});

const initCotizacionTable = async () => {
    catalogoDT = $("#cotizacionTable").DataTable({
        order: [],
        searching: false,
        responsive: true,
        language: {
            url: langFile,
        },
        ajax: {
            url: route("cotizaciones.index"),
            type: "GET",
            headers: {
                "X-CSRF-TOKEN": $("#csrf").attr("content"),
                Accept: "application/json",
            },
        },
        columns: [
            {
                data: "producto",
                render: (data) => data ?? "",
            },
            {
                data: "precio_unitario",
                render: (data) => data ?? "",
            },
            {
                data: "unidades",
                render: (data) => data ?? "",
            },
            {
                data: "total",
                render: (data) => data ?? "",
            },
        ],
    });
};

const gestionarServicios = async (id) => {
    event.preventDefault();
    try {
        const url = route("cot_servicios.index");
        const req = await fetch(url);
        if (!req.ok) throw new Error("Error al realizar la solicitud.");

        const modal = new bootstrap.Modal(document.getElementById("modal"));
        const view = await req.text();

        document.getElementById("modalSize").classList.add("modal-lg");
        document.getElementById("modalTitle").innerHTML = "Cotización | Servicios";
        document.getElementById("modalBody").innerHTML = view;

        modal.toggle();
        initServiciosTable();
    } catch (error) {
        showAlertGenericError(error);
    }
};

const initServiciosTable = () => {
    if ($.fn.DataTable.isDataTable("#serviciosCotizacionTable")) {
        $("#serviciosCotizacionTable").DataTable().destroy();
    }

    serviciosDT = $("#serviciosCotizacionTable").DataTable({
        order: [[0, "asc"]],
        searching: false,
        responsive: true,
        paging: false,
        info: false,
        language: {
            url: langFile,
        },
        ajax: {
            url: route("cot_servicios.index"),
            type: "GET",
            headers: {
                "X-CSRF-TOKEN": $("#csrf").attr("content"),
                Accept: "application/json",
            },
            dataSrc: (json) => {
                actualizarSelectServicios(json.disponibles ?? []);
                return json.data ?? [];
            },
        },
        columns: [
            {
                data: "orden",
                render: (data) => data ?? "",
            },
            {
                data: "servicio",
                render: (data) => data ?? "",
            },
            {
                data: "descripcion",
                render: (data) => data ?? "",
            },
            {
                data: null,
                render: (d) =>
                    `<button type="button" class="btn btn-danger" title="Eliminar" onclick="eliminarServicio(${d.id})"><i class="fa-regular fa-trash-can"></i></button>`,
            },
        ],
    });
};

const actualizarSelectServicios = (disponibles) => {
    const select = document.getElementById("servicio_id");
    const botonAgregar = document.querySelector("#registroServicioForm button[type='button']");

    if (!select) {
        return;
    }

    select.innerHTML = "";

    if (!disponibles.length) {
        select.innerHTML = `<option value="" disabled selected>No hay servicios disponibles</option>`;
        if (botonAgregar) {
            botonAgregar.disabled = true;
        }
        return;
    }

    disponibles.forEach((servicio) => {
        const option = document.createElement("option");
        option.value = servicio.id;
        option.textContent = servicio.servicio;
        select.appendChild(option);
    });

    if (botonAgregar) {
        botonAgregar.disabled = false;
    }
};

const actualizarListadoServicios = () => {
    if (serviciosDT) {
        serviciosDT.ajax.reload(null, false);
    }
};

const agregarServicio = async (cotizacionId) => {
    event.preventDefault();
    showLoadingProcess();

    const url = route("cot_servicios.store");
    const form = document.getElementById("registroServicioForm");
    const formData = new FormData(form);
    formData.append("cotizacion_id", cotizacionId);
    const init = setMethodHeaders("POST", formData);

    try {
        const req = await fetch(url, init);
        const res = await req.json();

        if (req.ok) {
            showAlertSuccess(res);
            actualizarListadoServicios();
        } else {
            showAlertError(res);
        }
    } catch (error) {
        showAlertGenericError(error);
    }
};

const eliminarServicio = async (id) => {
    event.preventDefault();
    Swal.fire({
        title: "¿Seguro que desea eliminar este servicio?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Eliminar",
        confirmButtonColor: "#cb4335",
        cancelButtonText: "Cancelar",
    }).then(async (result) => {
        if (result.isConfirmed) {
            const url = route("cot_servicios.destroy", {CotizacionServicio: id});
            const init = setMethodHeaders("DELETE");
            const req = await fetch(url, init);
            try {
                const res = await req.json();
                if (req.ok) {
                    showAlertSuccess(res);
                    actualizarListadoServicios();
                } else {
                    showAlertError(res);
                }
            } catch (error) {
                showAlertGenericError(error);
            }
        }
    });
};

const finalizarCotizacion = async (id) => {
    event.preventDefault();
    Swal.fire({
        title: "¿Seguro que desea finalizar esta cotización?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Aceptar",
        cancelButtonText: "Cancelar",
    }).then(async (result) => {
        if (result.isConfirmed) {
            const url = route("cotizaciones.finalizarCotizacion", id);
            const init = setMethodHeaders("GET");
            const req = await fetch(url, init);
            try {
                const res = await req.json();
                if (req.ok) {
                    showAlertSuccess(res);
                    if (res.next) {
                        window.location.href = res.next;
                    }
                } else {
                    showAlertError(res);
                }
            } catch (error) {
                showAlertGenericError(error);
            }
        }
    });
};

const descargarPdf = async (id) => {
    Swal.fire({
        title: "Generando PDF...",
        text: "Por favor espere unos segundos",
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    const url = route("cotizaciones.descargarPdfCotizacion", id);
    const init = setMethodHeaders("GET");
    const req = await fetch(url, init);
    try {
        const res = await req.json();
        if (req.ok) {
            Swal.close();

            showAlertSuccess(res);

            if (res.url_pdf) window.open(res.url_pdf, "_blank");
        } else {
            showAlertError(res);
        }
    } catch (error) {
        Swal.close();
        showAlertGenericError(error);
    }
}

const enviarCorreo = async (id) => {
    Swal.fire({
        title: "Enviando PDF...",
        text: "Por favor espere unos segundos",
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    const url = route("cotizaciones.enviarCorreoCotizacion", id);
    const init = setMethodHeaders("GET");
    const req = await fetch(url, init);
    try {
        const res = await req.json();
        if (req.ok) {
            Swal.close();

            showAlertSuccess(res);

            if (res.url_pdf) window.open(res.url_pdf, "_blank");
        } else {
            showAlertError(res);
        }
    } catch (error) {
        Swal.close();
        showAlertGenericError(error);
    }
}
