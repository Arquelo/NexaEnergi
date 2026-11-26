function showAlertMessage(message = "message", icon = "error") {
    Swal.fire({
        text: message,
        icon: icon,
    });
}

function showAlertSimple(title = "title", text = "text", icon = "error", showConfirmButtom = false
) {
    Swal.fire({
        title: title,
        text: text,
        icon: icon,
        showConfirmButton: showConfirmButtom,
    });
}

function showAlertSimpleIT(text = "text", icon = "error", showConfirmButtom = false
) {
    Swal.fire({
        text: text,
        icon: icon,
        showConfirmButton: showConfirmButtom,
    });
}

function showAlertHtml(title = "title", html = "<p>Error</p>", icon = "error", showConfirmButtom = false
) {
    Swal.fire({
        title: title,
        html: html,
        icon: icon,
        showConfirmButton: showConfirmButtom,
    });
}

function showAlertSuccess(res) {
    Swal.fire({
        html:
            [res.message, res.details].filter(Boolean).join("<br>") ||
            "se completo el proceso de forma exitosa.",
        icon: "success",
        showConfirmButton: true,
    });
}

function showAlertError(res) {
    let htmlMessage = "";

    //
    if (res.errors) {
        htmlMessage = Object.values(res.errors)
            .map((err) => `<div>${err}</div>`)
    } else {
        htmlMessage =
            [res.message, res.details].filter(Boolean).join("<br>") ||
            "Ups... hubo un error inesperado.";
    }

    Swal.fire({
        html: htmlMessage,
        icon: "error",
        showConfirmButton: true,
    });
}

// Funcion para mostrar error generico del try
function showAlertGenericError(error) {
    console.error(error);
    Swal.fire({
        title: "Error de Conexión!",
        text: "No se pudo conectar con el servidor, intenta de nuevo.",
        icon: "error",
        showConfirmButton: false,
    });
}

// Funcion para mostrar la barra de progreso de una funcion, nota solo lo inicia nunca lo cerrara
function showLoadingProcess() {
    Swal.fire({
        title: "Registrando",
        text: "Espera un momento por favor...",
        didOpen: () => Swal.showLoading(),
    });
}

function validarFormulario(form) {

    // 1. Validar inputs HTML nativos
    if (!form.checkValidity()) {
        form.reportValidity();
        return false;
    }
    // 2. Validar los consumos dinámicos
    const consumos = document.querySelectorAll(".consumo-input");
    let valido = true;

    consumos.forEach(input => {
        if (input.value === "" || input.value < 0) {
            input.classList.add("is-invalid");
            valido = false;
        } else {
            input.classList.remove("is-invalid");
        }
    });

    if (!valido) {
        Swal.fire({
            icon: "warning",
            title: "Consumos incompletos",
            text: "Debes llenar todos los consumos correctamente."
        });
        return false;
    }

    return true;
}


// function validateFormAndRunProcess(formValidate, action) {
//     const form = document.getElementById(formValidate);
//     if (!form.checkValidity()) {
//         form.reportValidity();
//     } else {
//         action();
//     }
// }

function initSelect2Modal(selector, placeholder = "Seleccione...") {
    const element = document.querySelector(selector);
    if (!element) return;
    $(element).select2({
        theme: "bootstrap-5",
        placeholder: placeholder,
        allowClear: true,
        width: "100%",
        dropdownParent: $("#modal")
    });
    // Agregar la clase border-input al contenedor visual
    $(element).next(".select2-container").addClass("border-input");
}

function initSelect2Normal(selector, placeholder = "Seleccione...") {
    const element = document.querySelector(selector);
    if (!element) return;
    $(element).select2({
        theme: "bootstrap-5",
        placeholder: placeholder,
        allowClear: true,
        width: "100%",
    });
    // Agregar la clase border-input al contenedor visual
    $(element).next(".select2-container").addClass("border-input");
}

function consultarFiltros() {
    let filtros = {};

    document.querySelectorAll("[id^='filtro_']").forEach((el) => {
        filtros[el.name] = el.value;
    });

    return filtros;
}
