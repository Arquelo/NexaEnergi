let catalogoDT;

document.addEventListener("DOMContentLoaded", async () => {
    initCatalogoTable();
});

const initCatalogoTable = async () => {
    catalogoDT = $("#catalogoTable").DataTable({
        order: [],
        searching: false,
        responsive: true,
        language: {
            url: langFile,
        },
        ajax: {
            url: route("cot_cat_tarifas.index"),
            type: "GET",
            headers: {
                "X-CSRF-TOKEN": $("#csrf").attr("content"),
                Accept: "application/json",
            },
            data: (d) => {
                let filtros = consultarFiltros();
                return {...d, ...filtros};
            },
        },
        columns: [
            {
                data: "tarifa",
                render: (data) => data ?? "",
            },
            {
                data: "costo",
                render: (data) => data ?? "",
            },
            {
                data: "pago_bimestral",
                render: (data) => data ?? "",
            },
            {
                data: "pago_anual",
                render: (data) => data ?? "",
            },
            {
                data: "tipo",
                render: (data) => data ?? "",
            },
            {
                data: null,
                render: (d) => {
                    let editarBtn = `<button type="button" class="btn btn-primary btn-sm m-1" title="Editar" onClick="editar(${d.id})"><i class="fa-solid fa-pen-to-square"></i></button>`;
                    let informacionResidencialPdfBtn = `<button type="button" class="btn btn-primary btn-sm m-1" title="Editar Detalles del Pdf" onClick="editarInformacionResidencial(${d.configuracion_pdf})"><i class="fa-solid fa-file-pdf"></i></button>`;
                    let informacionEmpresarialPdfBtn = `<button type="button" class="btn btn-primary btn-sm m-1" title="Editar Detalles del Pdf" onClick="editarInformacionEmpresarial(${d.configuracion_pdf})"><i class="fa-solid fa-file-pdf"></i></button>`;
                    let tarifaDetallesBtn = `<a class="btn btn-primary btn-sm m-1" title="Tarifa Detalles" href="${route('cot_cat_tarifa_detalles.index', {tarifa: d.id})}"><i class="fa-solid fa-circle-info"></i></a>`;
                    let tarifaVeranoBtn = `<a class="btn btn-primary btn-sm m-1" title="Tarifa Verano" href="${route('cot_cat_tarifa_verano.index', {tarifa: d.id})}"><i class="fa-solid fa-umbrella-beach"></i></a>`;
                    let tarifaFueraVeranoBtn = `<a class="btn btn-primary btn-sm m-1" title="Tarifa Fuera Verano" href="${route('cot_cat_tarifa_fuera_verano.index', {tarifa: d.id})}"><i class="fa-solid fa-cloud-sun-rain"></i></a>`;
                    let tarifaInformacionDac = `<a class="btn btn-primary btn-sm m-1" title="Tarifa Informacion Dac" href="${route('cot_cat_tarifa_informacion_dac.index', {tarifa: d.id})}"><i class="fa-solid fa-bolt"></i></a>`;
                    let eliminarBtn = `<button type="button" class="btn btn-danger btn-sm m-1" title="Eliminar" onClick="eliminar(${d.id})"><i class="fa-regular fa-trash-can"></i></button>`;

                    return editarBtn +
                        tarifaDetallesBtn +
                        tarifaVeranoBtn +
                        tarifaFueraVeranoBtn +
                        (d.es_residencial ? informacionResidencialPdfBtn : '') +
                        (d.es_empresarial ? informacionEmpresarialPdfBtn : '') +
                        (d.es_informacion_dac ? tarifaInformacionDac : '') +
                        eliminarBtn;
                },
            },
        ],
    });
};

const buscarBtn = document.getElementById("buscarBtn");
buscarBtn.addEventListener("click", function () {
    catalogoDT.ajax.reload();
});

const limpiarBtn = document.getElementById("limpiarBtn");
limpiarBtn.addEventListener("click", function () {
    filterForm.reset();
    catalogoDT.ajax.reload();
});

const nuevoBtn = document.getElementById("nuevoBtn");
nuevoBtn.addEventListener("click", async function () {
    try {
        const url = route("cot_cat_tarifas.create");
        const req = await fetch(url);
        if (!req.ok) throw new Error("Error al realizar la solicitud");
        // crear el modal nuevo
        const modal = new bootstrap.Modal(document.getElementById("modal"));
        // Obtener la respuesta como texto
        const view = await req.text();
        // Indicar la medida del modal
        document.getElementById("modalSize").classList.remove("modal-xl");
        // Indicar el titulo del modal
        document.getElementById("modalTitle").innerHTML =
            "Tarifa | Registrar";
        // Indicar el cuerpo del modal
        document.getElementById("modalBody").innerHTML = view;
        // Show the modal
        modal.toggle();
    } catch (error) {
        showAlertGenericError(error);
    }
});

const registrar = async () => {
    event.preventDefault();
    showLoadingProcess();
    // URL para registrar
    const url = route("cot_cat_tarifas.store");
    // Tomar el formulario de registro por si id
    const form = document.getElementById("registroForm");
    // Crear un objeto formData
    const formData = new FormData(form);
    // Indicar el metodo a usar
    const init = setMethodHeaders("POST", formData);
    try {
        // Hacer el request
        const req = await fetch(url, init);
        // Parsear la respuesta
        const res = await req.json();
        // Checar si el request fue exitoso
        if (req.ok) {
            showAlertSuccess(res);

            $(".modal").modal("hide");

            catalogoDT.ajax.reload();
        } else {
            showAlertError(res);
        }
    } catch (error) {
        showAlertGenericError(error);
    }
};

const editar = async (id) => {
    event.preventDefault();
    try {
        // Asignamos la ruta
        const url = route("cot_cat_tarifas.edit", {Tarifa: id});
        // Hacemos el request
        const req = await fetch(url);
        // Verificamos si la respuesta fue exitosa
        if (!req.ok) throw new Error("Error al realizar la solicitud.");
        // Create a new modal
        const modal = new bootstrap.Modal(document.getElementById("modal"));
        // Get the response as text
        const view = await req.text();
        // Set modal size
        document.getElementById("modalSize").classList.remove("modal-xl");
        // Set modal title
        document.getElementById("modalTitle").innerHTML =
            "Tarifa | Editar";
        // Set the modal's body to the view
        document.getElementById("modalBody").innerHTML = view;
        // Show the modal
        modal.toggle();
    } catch (error) {
        showAlertGenericError(error);
    }
};

const update = async (id) => {
    event.preventDefault();
    showLoadingProcess();
    // URL para registrar
    const url = route("cot_cat_tarifas.update", id);
    // Tomar el formulario de registro por si id
    const form = document.getElementById("editForm");
    // Crear un objeto formData
    const formData = new FormData(form);
    // Indicar el metodo a usar
    const init = setMethodHeaders("PUT", formData);
    try {
        // Hacer el request
        const req = await fetch(url, init);
        // Parsear la respuesta
        const res = await req.json();
        // Checar si el request fue exitoso
        if (req.ok) {
            showAlertSuccess(res);

            $(".modal").modal("hide");

            catalogoDT.ajax.reload();
        } else {
            showAlertError(res);
        }
    } catch (error) {
        showAlertGenericError(error);
    }
};

const eliminar = async (id) => {
    event.preventDefault();
    Swal.fire({
        title: "¿Seguro que desea eliminar este registro?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Eliminar",
        confirmButtonColor: "#cb4335",
        cancelButtonText: "Cancelar",
    }).then(async (result) => {
        if (result.isConfirmed) {
            const url = route("cot_cat_tarifas.destroy", id);
            const init = setMethodHeaders("DELETE");
            const req = await fetch(url, init);
            try {
                const res = await req.json();
                if (req.ok) {
                    showAlertSuccess(res);

                    $(".modal").modal("hide");

                    catalogoDT.ajax.reload();
                } else {
                    showAlertError(res);
                }
            } catch (error) {
                showAlertGenericError(error);
            }
        }
    });
};

const editarInformacionResidencial = async (id) => {
    event.preventDefault();
    try {
        // Asignamos la ruta
        const url = route("cot_cat_tarifas.mostrarDetallesPdfResidencial", {tarifa: id});
        // Hacemos el request
        const req = await fetch(url);
        // Verificamos si la respuesta fue exitosa
        if (!req.ok) throw new Error("Error al realizar la solicitud.");
        // Create a new modal
        const modal = new bootstrap.Modal(document.getElementById("modal"));
        // Get the response as text
        const view = await req.text();
        // Set modal size
        document.getElementById("modalSize").classList.add("modal-xl");
        // Set modal title
        document.getElementById("modalTitle").innerHTML = "Tarifa | Configuración PDF";
        // Set the modal's body to the view
        document.getElementById("modalBody").innerHTML = view;
        // Show the modal
        modal.toggle();
    } catch (error) {
        showAlertGenericError(error);
    }
};

const updateDetallesResidencialPdf = async (id) => {
    event.preventDefault();
    showLoadingProcess();
    // URL para registrar
    const url = route("cot_cat_tarifas.actualizarDetallesPdfResidencial", id);
    // Tomar el formulario de registro por si id
    const form = document.getElementById("editForm");
    // Crear un objeto formData
    const formData = new FormData(form);
    // Indicar el metodo a usar
    const init = setMethodHeaders("POST", formData);
    try {
        // Hacer el request
        const req = await fetch(url, init);
        // Parsear la respuesta
        const res = await req.json();
        // Checar si el request fue exitoso
        if (req.ok) {
            showAlertSuccess(res);

            $(".modal").modal("hide");

            catalogoDT.ajax.reload();
        } else {
            showAlertError(res);
        }
    } catch (error) {
        showAlertGenericError(error);
    }
};

const editarInformacionEmpresarial = async (id) => {
    event.preventDefault();
    try {
        // Asignamos la ruta
        const url = route("cot_cat_tarifas.mostrarDetallesPdfEmpresarial", {tarifa: id});
        // Hacemos el request
        const req = await fetch(url);
        // Verificamos si la respuesta fue exitosa
        if (!req.ok) throw new Error("Error al realizar la solicitud.");
        // Create a new modal
        const modal = new bootstrap.Modal(document.getElementById("modal"));
        // Get the response as text
        const view = await req.text();
        // Set modal size
        document.getElementById("modalSize").classList.add("modal-xl");
        // Set modal title
        document.getElementById("modalTitle").innerHTML = "Tarifa | Configuración PDF";
        // Set the modal's body to the view
        document.getElementById("modalBody").innerHTML = view;
        // Show the modal
        modal.toggle();
    } catch (error) {
        showAlertGenericError(error);
    }
};

const updateDetallesEmpresarialPdf = async (id) => {
    event.preventDefault();
    showLoadingProcess();
    // URL para registrar
    const url = route("cot_cat_tarifas.actualizarDetallesPdfEmpresarial", id);
    // Tomar el formulario de registro por si id
    const form = document.getElementById("editForm");
    // Crear un objeto formData
    const formData = new FormData(form);
    // Indicar el metodo a usar
    const init = setMethodHeaders("POST", formData);
    try {
        // Hacer el request
        const req = await fetch(url, init);
        // Parsear la respuesta
        const res = await req.json();
        // Checar si el request fue exitoso
        if (req.ok) {
            showAlertSuccess(res);

            $(".modal").modal("hide");

            catalogoDT.ajax.reload();
        } else {
            showAlertError(res);
        }
    } catch (error) {
        showAlertGenericError(error);
    }
};
