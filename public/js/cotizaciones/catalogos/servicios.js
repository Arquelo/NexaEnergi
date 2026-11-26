let catalogoDT;

document.addEventListener("DOMContentLoaded", async () => {
    initCatalogoTable();
});

const initCatalogoTable = async () => {
    catalogoDT = $("#catalogoTable").DataTable({
        order: [[0, "asc"]],
        searching: false,
        responsive: true,
        language: {
            url: langFile,
        },
        ajax: {
            url: route("cot_cat_servicios.index"),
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
                render: (d) => {
                    const verImagen = d.imagen_url
                        ? `<a class="btn btn-primary" href="${d.imagen_url}" target="_blank" rel="noopener"><i class="fa-solid fa-eye"></i></a>`
                        : `<button type="button" class="btn btn-secondary" disabled><i class="fa-solid fa-eye"></i></button>`;
                    return `${verImagen}
                    <button type="button" class="btn btn-primary" title="Editar" onclick="editar(${d.id})"><i class="fa-solid fa-pen-to-square"></i></button>`;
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

const editar = async (id) => {
    event.preventDefault();
    try {
        const url = route("cot_cat_servicios.edit", {Servicio: id});
        const req = await fetch(url);
        if (!req.ok) throw new Error("Error al realizar la solicitud.");

        const modal = new bootstrap.Modal(document.getElementById("modal"));
        const view = await req.text();

        document.getElementById("modalSize").classList.add("modal-lg");
        document.getElementById("modalTitle").innerHTML = "Servicio | Editar";
        document.getElementById("modalBody").innerHTML = view;

        modal.toggle();
    } catch (error) {
        showAlertGenericError(error);
    }
};

const update = async (id) => {
    event.preventDefault();
    showLoadingProcess();

    const url = route("cot_cat_servicios.update", id);
    const form = document.getElementById("editForm");
    const formData = new FormData(form);
    formData.append("_method", "PUT");
    const init = setMethodHeaders("POST", formData);

    try {
        const req = await fetch(url, init);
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
};
