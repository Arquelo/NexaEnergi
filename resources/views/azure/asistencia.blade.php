@extends('templates.navbar')
@section('title', config('app.name', 'NexaEnergi') . ' - Asistencia IA')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/page_agent_chat.css') }}">
@endpush

@section('content')
    <div class="ne-agent-shell">
    @include('azure.partials.nav')
    <div class="ne-agent" id="neAgentChat"
         data-chat-url="{{ route('agent.chat') }}"
         data-historial-url="{{ route('agent.conversaciones') }}"
         data-conversacion-url-template="{{ url('/agent/conversaciones') }}/__ID__">
        <aside class="ne-agent__intro">
            <div class="ne-agent__eyebrow">
                <i class="fa-solid fa-wand-magic-sparkles"></i>
                Asistencia IA
            </div>
            <h1 class="ne-agent__title">Tu copiloto solar</h1>
            <p class="ne-agent__lead">
                Consulta dudas de cotización, catálogos y flujo operativo.
                El asistente responde con el contexto de NexaEnergi.
            </p>

            <div class="ne-agent__history">
                <div class="ne-agent__history-head">
                    <strong>Historial</strong>
                    <button type="button" class="ne-agent__history-new" id="agentResetBtn" title="Nueva conversación">
                        <i class="fa-solid fa-plus"></i>
                        Nueva
                    </button>
                </div>
                <div class="ne-agent__history-list" id="agentHistoryList" role="list">
                    <p class="ne-agent__history-empty" id="agentHistoryEmpty">Cargando conversaciones…</p>
                </div>
            </div>

            <div class="ne-agent__meta">
                <span class="ne-agent__status" id="agentStatusDot" aria-hidden="true"></span>
                <span id="agentStatusText">Listo para conversar</span>
            </div>
        </aside>

        <section class="ne-agent__panel" aria-label="Chat con el asistente">
            <header class="ne-agent__panel-head">
                <div class="ne-agent__avatar" aria-hidden="true">
                    <i class="fa-solid fa-robot"></i>
                </div>
                <div>
                    <strong id="agentPanelTitle">Asistente NexaBot</strong>
                    <small id="agentPanelSubtitle">Respuestas en tiempo real vía Azure AI</small>
                </div>
            </header>

            <div class="ne-agent__messages" id="agentMessages" role="log" aria-live="polite">
                <div class="ne-agent__bubble ne-agent__bubble--assistant ne-agent__bubble--welcome">
                    <div class="ne-agent__bubble-label">Asistente</div>
                    <p>Hola. Soy el asistente de NexaEnergi. Pregúntame sobre cotizaciones, catálogos o el flujo del sistema y te guío paso a paso.</p>
                </div>
            </div>

            <form class="ne-agent__composer" id="agentChatForm" autocomplete="off">
                <label class="visually-hidden" for="agentMessageInput">Mensaje</label>
                <textarea
                    id="agentMessageInput"
                    name="message"
                    rows="1"
                    maxlength="8000"
                    placeholder="Escribe tu pregunta…"
                    required
                ></textarea>
                <button type="submit" class="ne-agent__send" id="agentSendBtn" title="Enviar">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>Enviar</span>
                </button>
            </form>
        </section>
    </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/azure/agent_chat.js') }}"></script>
@endpush
