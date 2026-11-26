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
            url: route("cot_cat_categorias.index"),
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
                data: "categoria",
                render: (data) => data ?? "",
            },
            {
                data: "tipo_producto",
                render: (data) => data ?? "",
            },
            {
                data: null,
                render: (d) =>
                    `<button type="button" class="btn btn-primary" title="Editar" onclick="editar(${d.id})"><i class="fa-solid fa-pen-to-square"></i></button>
                    <button type="button" class="btn btn-danger" title="Eliminar" onclick="eliminar(${d.id})"><i class="fa-regular fa-trash-can"></i></button>`,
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
        const url = route("cot_cat_categorias.create");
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
            "Categoria | Registrar";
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
    const url = route("cot_cat_categorias.store");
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
        const url = route("cot_cat_categorias.edit", {Categoría: id});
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
            "Categoria | Editar";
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
    const url = route("cot_cat_categorias.update", id);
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
            const url = route("cot_cat_categorias.destroy", id);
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
