<nav class="ne-agent-nav" aria-label="Secciones del asistente">
    <a href="{{ route('agent.index') }}" class="{{ request()->routeIs('agent.index') ? 'is-active' : '' }}">
        <i class="fa-solid fa-comments"></i> Conversación
    </a>
    <a href="{{ route('agent.rendimiento') }}" class="{{ request()->routeIs('agent.rendimiento') ? 'is-active' : '' }}">
        <i class="fa-solid fa-chart-column"></i> Rendimiento
    </a>
    <a href="{{ route('agent.acciones') }}" class="{{ request()->routeIs('agent.acciones') ? 'is-active' : '' }}">
        <i class="fa-solid fa-list-check"></i> Acciones
    </a>
</nav>
