document.addEventListener("DOMContentLoaded", () => {
    // Botones para seleccionar individualmente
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
            const url = route("cot_registrar_inversor");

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

    // Botón para calcular automáticamente (usa el endpoint de recalcular)
    const btnCalcular = document.getElementById('btn-calcular-automatico');
    if (btnCalcular) {
        btnCalcular.addEventListener('click', async (e) => {
            e.preventDefault();
            try {
                const confirmation = await Swal.fire({
                    title: '¿Confirmar acción?',
                    text: '¿Deseas calcular automáticamente el inversor necesario para esta cotización?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, calcular',
                    cancelButtonText: 'Cancelar'
                });

                if (!confirmation.isConfirmed) return;

                showLoadingProcess();
                const url = route('cot_productos.recalcular');
                const formData = new FormData();
                formData.append('calculo_automatico', 1);
                const init = setMethodHeaders('POST', formData);
                const req = await fetch(url, init);
                const res = await req.json();
                console.log(res);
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
    }
});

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
