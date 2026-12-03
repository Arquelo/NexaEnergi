document.addEventListener("DOMContentLoaded", () => {

    const fareSelect = document.getElementById("fareSelect");
    const receiptSelect = document.getElementById("receiptSelect");
    const tableBody = document.getElementById("tableBody");
    const precisionBar = document.getElementById("precisionBar");
    const precisionText = document.getElementById("precisionText");
    const precisionPercent = document.getElementById("precisionPercent");

    let costoTarifa = 0;

    // Detecta el costo desde data-costo
    fareSelect.addEventListener("change", () => {
        const option = fareSelect.options[fareSelect.selectedIndex];
        costoTarifa = parseFloat(option.dataset.costo ?? 0);
        recalcular();
    });

    // Crea las filas según mensual / bimestral
    receiptSelect.addEventListener("change", () => {
        const tipo = receiptSelect.value;
        generarFilas(tipo);
    });

    // Genera filas según tipo de recibo
    function generarFilas(tipo) {
        tableBody.innerHTML = "";

        const total = (tipo === "1") ? 12 : 6;

        for (let i = 1; i <= total; i++) {
            const tr = document.createElement("tr");
            tr.innerHTML = `
                <td>${i}</td>
                <td><input class="form-control border-input consumo-input" value="0" required></td>
                <td class="precio-cell">$0.00</td>
            `;
            tableBody.appendChild(tr);
        }

        activarEventos();
    }

    // Activa eventos para recalcular
    function activarEventos() {
        document.querySelectorAll(".consumo-input").forEach(input => {
            input.addEventListener("input", recalcular);
        });
    }

    function recalcular() {

        let filas = document.querySelectorAll("#tableBody tr");
        let llenas = 0;

        filas.forEach(fila => {

            const consumo = parseFloat(fila.querySelector(".consumo-input").value || 0);

            if (consumo > 0) llenas++;

            const precioCell = fila.querySelector(".precio-cell");
            const costo = (consumo * costoTarifa).toFixed(2);

            precioCell.textContent = "$" + costo;
        });

        actualizarPrecision(llenas, filas.length);
    }

    function actualizarPrecision(llenadas, total) {

        const porcentaje = total > 0 ? (llenadas * 100) / total : 0;
        const porcentajeEntero = Math.round(porcentaje);
        precisionBar.style.width = porcentaje + "%";
        if (precisionPercent) {
            precisionPercent.textContent = porcentajeEntero + "%";
        }

        if (porcentaje === 0) {
            precisionText.textContent = "Empieza a rellenar tus datos";
            precisionBar.style.background = "#94A3B8";
        } else if (porcentaje < 50) {
            precisionText.textContent = "¡Introduce más datos!";
            precisionBar.style.background = "#EF4444";
        } else if (porcentaje < 80) {
            precisionText.textContent = "¡Un poco más!";
            precisionBar.style.background = "#F59E0B";
        } else if (porcentaje < 100) {
            precisionText.textContent = "¡Ya casi!";
            precisionBar.style.background = "linear-gradient(90deg, #005CF5, #00CDE5)";
        } else {
            precisionText.textContent = "¡Listo!";
            precisionBar.style.background = "linear-gradient(90deg, #0066F5, #00CDE5, #91DD26)";
        }
    }
});

$('#cliente_id').on('select2:select', function (e) {
    const correo = e.params.data.element.dataset.correo;
    const telefono = e.params.data.element.dataset.telefono;
    document.getElementById("correo").value = correo ?? "";
    document.getElementById("telefono").value = telefono ?? "";
});
const registrar = async () => {
    event.preventDefault();
    showLoadingProcess();
    const url = route("cotizaciones.store");

    const form = document.getElementById("registroForm");

    const formData = new FormData(form);

    const consumos = document.querySelectorAll(".consumo-input");

    consumos.forEach((input) => {
        formData.append("consumo[]", input.value || 0);
    });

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
};

initSelect2Normal("#cliente_id", "Seleccione cliente...");
