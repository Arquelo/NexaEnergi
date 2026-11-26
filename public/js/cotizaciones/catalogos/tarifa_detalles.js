let catalogoDT;

document.addEventListener("DOMContentLoaded", async () => {
    const tarifa_id = document.getElementById("tarifa_id").value;
    initCatalogoTable(tarifa_id);
});

const initCatalogoTable = async (tarifa_id) => {
    catalogoDT = $("#tarifaDetalleTable").DataTable({
        order: [],
        searching: false,
        responsive: true,
        language: {
            url: langFile,
        },
        ajax: {
            url: route("cot_cat_tarifa_detalles.index", {tarifa: tarifa_id}),
            type: "GET",
            headers: {
                "X-CSRF-TOKEN": $("#csrf").attr("content"),
                Accept: "application/json",
            },
            data: (d) => {
                d.tarifa_id = tarifa_id;
                return d;
            },
        },
        columns: [
            {
                data: "mes",
                render: (data) => data ?? "",
            },
            {
                data: "consumo_basico",
                render: (data) => data ?? "",
            },
            {
                data: "consumo_intermedio_bajo",
                render: (data) => data ?? "",
            },
            {
                data: "consumo_intermedio_alto",
                render: (data) => data ?? "",
            },
            {
                data: "consumo_excedente",
                render: (data) => data ?? "",
            },
            {
                data: null,
                render: (d) =>
                    `<button type="button" class="btn btn-primary" title="Editar" onclick="editar(${d.id})"><i class="fa-solid fa-pen-to-square"></i></button>`,
            },
        ],
    });
};

const editar = async (id) => {
    event.preventDefault();
    try {
        // Asignamos la ruta
        const url = route("cot_cat_tarifa_detalles.edit", {TarifaDetalle: id});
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
        document.getElementById("modalTitle").innerHTML = "Tarifa Detalle | Editar";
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
    const url = route("cot_cat_tarifa_detalles.update", id);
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
