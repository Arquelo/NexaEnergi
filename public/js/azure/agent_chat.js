(() => {
    const root = document.getElementById("neAgentChat");
    if (!root) return;

    const chatUrl = root.dataset.chatUrl;
    const historialUrl = root.dataset.historialUrl;
    const conversacionUrlTemplate = root.dataset.conversacionUrlTemplate;
    const form = document.getElementById("agentChatForm");
    const input = document.getElementById("agentMessageInput");
    const sendBtn = document.getElementById("agentSendBtn");
    const resetBtn = document.getElementById("agentResetBtn");
    const messages = document.getElementById("agentMessages");
    const historyList = document.getElementById("agentHistoryList");
    const historyEmpty = document.getElementById("agentHistoryEmpty");
    const panelTitle = document.getElementById("agentPanelTitle");
    const panelSubtitle = document.getElementById("agentPanelSubtitle");
    const statusDot = document.getElementById("agentStatusDot");
    const statusText = document.getElementById("agentStatusText");
    const hints = document.getElementById("agentHints");

    let conversacionId = null;
    let isBusy = false;

    const welcomeHtml = `
        <div class="ne-agent__bubble ne-agent__bubble--assistant ne-agent__bubble--welcome">
            <div class="ne-agent__bubble-label">Asistente</div>
            <p>Hola. Soy el asistente de NexaEnergi. Pregúntame sobre cotizaciones, catálogos o el flujo del sistema y te guío paso a paso.</p>
        </div>
    `;

    const setStatus = (mode, text) => {
        statusDot.classList.remove("is-busy", "is-error");
        if (mode === "busy") statusDot.classList.add("is-busy");
        if (mode === "error") statusDot.classList.add("is-error");
        statusText.textContent = text;
    };

    const escapeHtml = (value) =>
        String(value ?? "")
            .replaceAll("&", "&amp;")
            .replaceAll("<", "&lt;")
            .replaceAll(">", "&gt;")
            .replaceAll('"', "&quot;")
            .replaceAll("'", "&#39;");

    const formatRelative = (iso) => {
        if (!iso) return "Sin actividad";
        const date = new Date(iso);
        if (Number.isNaN(date.getTime())) return "Sin actividad";

        const diffMs = Date.now() - date.getTime();
        const mins = Math.floor(diffMs / 60000);
        if (mins < 1) return "Ahora";
        if (mins < 60) return `Hace ${mins} min`;
        const hours = Math.floor(mins / 60);
        if (hours < 24) return `Hace ${hours} h`;
        const days = Math.floor(hours / 24);
        if (days < 7) return `Hace ${days} d`;
        return date.toLocaleDateString("es-MX", {
            day: "2-digit",
            month: "short",
        });
    };

    const scrollToBottom = () => {
        messages.scrollTop = messages.scrollHeight;
    };

    const bubbleRoleClass = (rol) => {
        if (rol === "user") return "user";
        if (rol === "error") return "error";
        return "assistant";
    };

    const bubbleLabel = (rol) => {
        if (rol === "user") return "Tú";
        if (rol === "error") return "Error";
        return "Asistente";
    };

    const toolStatusLabel = (estado) => {
        const map = {
            completado: "Completado",
            fallido: "Fallido",
            procesando: "Procesando",
            incompleto: "Incompleto",
            cancelado: "Cancelado",
            solicitado: "Solicitado",
            desconocido: "En curso",
        };
        return map[estado] || "Herramienta";
    };

    const renderToolsHtml = (herramientas = []) => {
        if (!Array.isArray(herramientas) || !herramientas.length) {
            return "";
        }

        const chips = herramientas
            .map((tool) => {
                const label = escapeHtml(tool.label || tool.nombre_herramienta || "Herramienta");
                const estado = escapeHtml(tool.estado || "desconocido");
                return `
                    <li class="ne-agent__tool is-${estado}">
                        <i class="fa-solid fa-wrench" aria-hidden="true"></i>
                        <span class="ne-agent__tool-label">${label}</span>
                        <span class="ne-agent__tool-state">${toolStatusLabel(tool.estado)}</span>
                    </li>
                `;
            })
            .join("");

        return `
            <div class="ne-agent__tools" aria-label="Herramientas utilizadas">
                <div class="ne-agent__tools-title">Herramientas usadas</div>
                <ul class="ne-agent__tools-list">${chips}</ul>
            </div>
        `;
    };

    const appendBubble = (role, text, herramientas = []) => {
        const bubble = document.createElement("div");
        bubble.className = `ne-agent__bubble ne-agent__bubble--${bubbleRoleClass(role)}`;
        const toolsHtml = role === "assistant" ? renderToolsHtml(herramientas) : "";
        bubble.innerHTML = `
            <div class="ne-agent__bubble-label">${bubbleLabel(role)}</div>
            ${toolsHtml}
            <p>${escapeHtml(text)}</p>
        `;
        messages.appendChild(bubble);
        scrollToBottom();
        return bubble;
    };

    const renderMessages = (items = []) => {
        messages.innerHTML = "";
        const visibles = items.filter((item) => {
            const contenido = String(item.contenido || "").trim();
            const hasTools = Array.isArray(item.herramientas) && item.herramientas.length > 0;
            return (contenido !== "" || hasTools) && item.estado !== "fallido";
        });

        if (!visibles.length) {
            messages.innerHTML = welcomeHtml;
            return;
        }

        visibles.forEach((item) => {
            appendBubble(
                item.rol === "user" ? "user" : "assistant",
                item.contenido || "",
                item.herramientas || []
            );
        });
        scrollToBottom();
    };

    const appendTyping = () => {
        const bubble = document.createElement("div");
        bubble.className = "ne-agent__bubble ne-agent__bubble--assistant";
        bubble.dataset.typing = "1";
        bubble.innerHTML = `
            <div class="ne-agent__bubble-label">Asistente</div>
            <div class="ne-agent__typing" aria-label="Escribiendo">
                <span></span><span></span><span></span>
            </div>
        `;
        messages.appendChild(bubble);
        scrollToBottom();
        return bubble;
    };

    const removeTyping = () => {
        messages.querySelectorAll('[data-typing="1"]').forEach((el) => el.remove());
    };

    const autosize = () => {
        input.style.height = "auto";
        input.style.height = `${Math.min(input.scrollHeight, 140)}px`;
    };

    const markActiveHistory = (id) => {
        historyList.querySelectorAll(".ne-agent__history-item").forEach((btn) => {
            btn.classList.toggle("is-active", String(btn.dataset.id) === String(id));
        });
    };

    const setBusy = (busy) => {
        isBusy = busy;
        sendBtn.disabled = busy;
        input.disabled = busy;
        resetBtn.disabled = busy;
        root.querySelectorAll(".ne-agent__hint, .ne-agent__history-item").forEach((btn) => {
            btn.disabled = busy;
        });
        if (busy) {
            setStatus("busy", "Consultando al agente…");
        } else {
            setStatus("ready", "Listo para conversar");
        }
    };

    const setHintsVisible = (visible) => {
        if (!hints) return;
        hints.hidden = !visible;
    };

    const renderHistory = (items = []) => {
        historyList.querySelectorAll(".ne-agent__history-item").forEach((el) => el.remove());

        if (!items.length) {
            historyEmpty.hidden = false;
            historyEmpty.textContent = "Aún no hay conversaciones guardadas.";
            return;
        }

        historyEmpty.hidden = true;

        items.forEach((item) => {
            const btn = document.createElement("button");
            btn.type = "button";
            btn.className = "ne-agent__history-item";
            btn.dataset.id = item.id;
            btn.setAttribute("role", "listitem");
            if (String(item.id) === String(conversacionId)) {
                btn.classList.add("is-active");
            }
            btn.innerHTML = `
                <span class="ne-agent__history-title">${escapeHtml(item.titulo)}</span>
                <span class="ne-agent__history-meta">${escapeHtml(formatRelative(item.ultimo_mensaje_at || item.created_at))}</span>
            `;
            btn.addEventListener("click", () => openConversacion(item.id));
            historyList.appendChild(btn);
        });
    };

    const loadHistorial = async () => {
        try {
            const req = await fetch(historialUrl, {
                headers: {
                    Accept: "application/json",
                    "X-CSRF-TOKEN": $("#csrf").attr("content"),
                },
            });
            const res = await req.json();
            if (!req.ok) {
                historyEmpty.hidden = false;
                historyEmpty.textContent = "No se pudo cargar el historial.";
                return;
            }
            renderHistory(res.data || []);
        } catch (_error) {
            historyEmpty.hidden = false;
            historyEmpty.textContent = "No se pudo cargar el historial.";
        }
    };

    const openConversacion = async (id) => {
        if (isBusy || !id) return;

        setBusy(true);
        setStatus("busy", "Cargando conversación…");

        try {
            const url = conversacionUrlTemplate.replace("__ID__", id);
            const req = await fetch(url, {
                headers: {
                    Accept: "application/json",
                    "X-CSRF-TOKEN": $("#csrf").attr("content"),
                },
            });
            const res = await req.json();

            if (!req.ok) {
                setStatus("error", "No se pudo abrir la conversación");
                appendBubble(
                    "error",
                    [res.message, res.details].filter(Boolean).join("\n") ||
                        "No fue posible cargar el historial."
                );
                return;
            }

            const data = res.data || {};
            const conversacion = data.conversacion || {};
            conversacionId = conversacion.id || id;
            panelTitle.textContent = conversacion.titulo || "Conversación";
            panelSubtitle.textContent = "Continuando conversación guardada";
            setHintsVisible(false);
            renderMessages(data.mensajes || []);
            markActiveHistory(conversacionId);
            setStatus("ready", "Conversación cargada");
            input.focus();
        } catch (error) {
            setStatus("error", "Error de conexión");
            appendBubble(
                "error",
                error?.message || "No fue posible cargar la conversación."
            );
        } finally {
            setBusy(false);
        }
    };

    const startNuevaConversacion = () => {
        if (isBusy) return;
        conversacionId = null;
        panelTitle.textContent = "Asistente NexaEnergi";
        panelSubtitle.textContent = "Respuestas en tiempo real vía Azure AI";
        setHintsVisible(true);
        messages.innerHTML = welcomeHtml;
        markActiveHistory(null);
        setStatus("ready", "Nueva conversación");
        input.focus();
    };

    const sendMessage = async (rawMessage) => {
        const message = String(rawMessage || "").trim();
        if (!message || isBusy) return;

        appendBubble("user", message);
        input.value = "";
        autosize();
        setHintsVisible(false);

        const typing = appendTyping();
        setBusy(true);

        const body = new FormData();
        body.append("message", message);
        if (conversacionId) {
            body.append("conversacion_id", conversacionId);
        }

        try {
            const req = await fetch(chatUrl, setMethodHeaders("POST", body));
            const res = await req.json();

            removeTyping();

            if (!req.ok) {
                setStatus("error", "No se pudo completar la consulta");
                appendBubble(
                    "error",
                    [res.message, res.details].filter(Boolean).join("\n") ||
                        "Hubo un problema al consultar al asistente."
                );
                return;
            }

            const data = res.data || {};
            if (data.conversacion_id) {
                conversacionId = data.conversacion_id;
            }
            appendBubble(
                "assistant",
                data.message || "El asistente no devolvió texto en esta respuesta.",
                data.herramientas || []
            );
            setStatus("ready", "Listo para conversar");
            await loadHistorial();
            markActiveHistory(conversacionId);
            if (conversacionId && panelTitle.textContent === "Asistente NexaEnergi") {
                panelSubtitle.textContent = "Conversación en curso";
            }
        } catch (error) {
            removeTyping();
            setStatus("error", "Error de conexión");
            appendBubble(
                "error",
                error?.message || "No fue posible contactar al asistente."
            );
        } finally {
            typing.remove();
            setBusy(false);
            input.focus();
        }
    };

    form.addEventListener("submit", (event) => {
        event.preventDefault();
        sendMessage(input.value);
    });

    input.addEventListener("input", autosize);

    input.addEventListener("keydown", (event) => {
        if (event.key === "Enter" && !event.shiftKey) {
            event.preventDefault();
            sendMessage(input.value);
        }
    });

    document.querySelectorAll(".ne-agent__hint").forEach((btn) => {
        btn.addEventListener("click", () => {
            const prompt = btn.dataset.prompt || btn.textContent;
            sendMessage(prompt);
        });
    });

    resetBtn.addEventListener("click", startNuevaConversacion);

    autosize();
    loadHistorial();
    input.focus();
})();
