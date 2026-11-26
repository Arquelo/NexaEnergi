document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".seleccionar-producto").forEach(boton => {
        boton.addEventListener("click", async (event) => {
            event.preventDefault();
            showLoadingProcess();
            // Tomar el ID desde el data-id
            const productoId = boton.dataset.id;
            // Crear formData manualmente (no hay formulario aquí)
            const formData = new FormData();
            formData.append("producto_id", productoId);
            // Ruta generada por ziggy
            const url = route("cot_registrar_panel");

            const init = setMethodHeaders("POST", formData);
            try {
                const req = await fetch(url, init);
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
        });
    });
});

// Ver el producto
const verProductoDetalles = async (id) => {
    event.preventDefault();
    try {
        // Asignamos la ruta
        const url = route("cotizaciones.verProductoDetalles", {Producto: id});
        // Hacemos el request
        const req = await fetch(url);
        // Verificamos si la respuesta fue exitosa
        if (!req.ok) throw new Error("Error al realizar la solicitud.");
        // Create a new modal
        const modal = new bootstrap.Modal(document.getElementById("modal"));
        // Get the response as text
        const view = await req.text();
        // Set modal size
        document.getElementById("modalSize").classList.add("modal-lg");
        // Set modal title
        document.getElementById("modalTitle").innerHTML = "Producto | Ver Detalles";
        // Set the modal's body to the view
        document.getElementById("modalBody").innerHTML = view;
        // Show the modal
        modal.toggle();
    } catch (error) {
        showAlertGenericError(error);
    }
};
