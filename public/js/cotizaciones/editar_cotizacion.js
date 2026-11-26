let catalogoDT;

document.addEventListener("DOMContentLoaded", async () => {
    const cotizacion_id = document.getElementById("cotizacion_id").value;
    initCatalogoTable(cotizacion_id);
});

const initCatalogoTable = async (cotizacion_id) => {
    catalogoDT = $("#catalogoTable").DataTable({
        order: [],
        searching: false,
        responsive: true,
        language: {
            url: langFile,
        },
        ajax: {
            url: route("cotizaciones.editarCotizacion", {Cotizacion: cotizacion_id}),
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
                data: "producto",
                render: (data) => data ?? "",
            },
            {
                data: "caracteristicas",
                render: (data) => data ?? "",
            }, {
                data: "unidades",
                render: (data) => data ?? "",
            },
            {
                data: "tipo_producto",
                render: (data) => data ?? "",
            }, {
                data: "precio_unitario",
                render: (data) => data ?? "",
            },
            {
                data: "total",
                render: (data) => data ?? "",
            },
            {
                data: null,
                render: (d) => {
                    let editarBtn = `<button type="button" class="btn btn-primary" title="Editar" onclick="editar(${d.id})"><i class="fa-solid fa-pen-to-square"></i></button>`;
                    let eliminarBtn = `<button type="button" class="btn btn-danger" title="Eliminar" onclick="eliminar(${d.id})"><i class="fa-regular fa-trash-can"></i></button>`;

                    return editarBtn + (d.es_eliminable == true ? eliminarBtn : '');
                }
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
        const url = route("cot_productos.create");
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
            "Cotización | Productos";
        // Indicar el cuerpo del modal
        document.getElementById("modalBody").innerHTML = view;
        // Show the modal
        modal.toggle();
        // Iniciar el select2
        initSelect2Modal("#producto_id", "Seleccione producto...");

        $('#producto_id').on('select2:select', function (e) {
            const precio = e.params.data.element.dataset.precio;
            document.getElementById("precio_unitario").value = precio ?? "";
        });

    } catch (error) {
        showAlertGenericError(error);
    }
});

const registrar = async (id) => {
    event.preventDefault();
    showLoadingProcess();
    // URL para registrar
    const url = route("cot_productos.store");
    // Tomar el formulario de registro por si id
    const form = document.getElementById("registroForm");
    // Crear un objeto formData
    const formData = new FormData(form);
    formData.append("cotizacion_id", id);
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
        const url = route("cot_productos.edit", {Producto: id});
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
            "Cotización | Productos";
        // Set the modal's body to the view
        document.getElementById("modalBody").innerHTML = view;
        // Show the modal
        modal.toggle();

        $('#producto_id').on('select2:select', function (e) {
            const precio = e.params.data.element.dataset.precio;
            document.getElementById("precio_unitario").value = precio ?? "";
        });

    } catch (error) {
        showAlertGenericError(error);
    }
};

const update = async (id) => {
    event.preventDefault();
    showLoadingProcess();
    // URL para registrar
    const url = route("cot_productos.update", {Producto: id});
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
            const url = route("cot_productos.destroy", {Producto: id});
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

const recalcularBtn = document.getElementById("recalcularBtn");
recalcularBtn.addEventListener("click", async function () {
    event.preventDefault();
    Swal.fire({
        title: "¿Seguro que desea recalcular los Paneles y Inversores?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Calcular",
        cancelButtonText: "Cancelar",
    }).then(async (result) => {
        if (result.isConfirmed) {
            const url = route("cot_productos.recalcular");
            const init = setMethodHeaders("POST");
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
});
