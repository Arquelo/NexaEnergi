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
            url: route("cot_cat_productos_iniciales.index"),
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
                data: "precio_mxn",
                render: (data) => data ?? "",
            },
            {
                data: "categoria",
                render: (data) => data ?? "",
            },
            {
                data: "sincroniza_con_paneles",
                render: (data) => data ?? "",
            },
            {
                data: null,
                render: (d) =>
                    `<button type="button" class="btn btn-danger" title="Eliminar" onclick="eliminar(${d.id})"><i class="fa-regular fa-trash-can"></i></button>`,
            },
        ],
    });
};

const nuevoBtn = document.getElementById("nuevoBtn");
nuevoBtn.addEventListener("click", async function () {
    try {
        const url = route("cot_cat_productos_iniciales.create");
        const req = await fetch(url);
        if (!req.ok) throw new Error("Error al realizar la solicitud");
        // crear el modal nuevo
        const modal = new bootstrap.Modal(document.getElementById("modal"));
        // Obtener la respuesta como texto
        const view = await req.text();
        // Indicar la medida del modal
        document.getElementById("modalSize").classList.remove("modal-lg");
        // Indicar el titulo del modal
        document.getElementById("modalTitle").innerHTML = "Producto Inicial | Registrar";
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
    const url = route("cot_cat_productos_iniciales.store");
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
            const url = route("cot_cat_productos_iniciales.destroy", id);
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
