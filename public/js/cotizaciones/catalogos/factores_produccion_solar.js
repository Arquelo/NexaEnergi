let factoresDT;

document.addEventListener("DOMContentLoaded", () => {
	initFactoresTable();
});

const initFactoresTable = () => {
	factoresDT = $("#catalogoTable").DataTable({
		order: [],
		searching: false,
		responsive: true,
		language: {
			url: langFile,
		},
		ajax: {
			url: route("cot_cat_factor_produccion_solar.index"),
			type: "GET",
			headers: {
				"X-CSRF-TOKEN": $("#csrf").attr("content"),
				Accept: "application/json",
			},
		},
		columns: [
			{
				data: "factor",
				render: (data) => data ?? "",
			},
			{
				data: "valor",
				render: (data) => data ?? "",
			},
			{
				data: null,
				render: (d) =>
					`<button type="button" class="btn btn-primary btn-sm" title="Editar" onclick="editar(${d.id})"><i class="fa-solid fa-pen-to-square"></i></button>`,
			},
		],
	});
};

const editar = async (id) => {
	event.preventDefault();
	try {
		const url = route("cot_cat_factor_produccion_solar.edit", { FactorProduccionSolar: id });
		const req = await fetch(url);
		if (!req.ok) throw new Error("Error al realizar la solicitud.");

		const modal = new bootstrap.Modal(document.getElementById("modal"));
		const view = await req.text();

		document.getElementById("modalSize").classList.add("modal-md");
		document.getElementById("modalTitle").innerHTML = "Factores de Producción Solar | Editar";
		document.getElementById("modalBody").innerHTML = view;

		modal.toggle();
	} catch (error) {
		showAlertGenericError(error);
	}
};

const update = async (id) => {
	event.preventDefault();
	showLoadingProcess();

	const url = route("cot_cat_factor_produccion_solar.update", id);
	const form = document.getElementById("editForm");
	const formData = new FormData(form);
	const init = setMethodHeaders("PUT", formData);

	try {
		const req = await fetch(url, init);
		const res = await req.json();

		if (req.ok) {
			showAlertSuccess(res);
			$(".modal").modal("hide");
			factoresDT.ajax.reload();
		} else {
			showAlertError(res);
		}
	} catch (error) {
		showAlertGenericError(error);
	}
};
