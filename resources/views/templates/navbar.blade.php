@extends('templates.layout')

@section('body')
    <div class="ne-app">
        <nav class="navbar navbar-expand-lg ne-navbar nexa-navbar">
            <div class="container-fluid">
                <a href="{{ route('crear_cotizacion') }}" class="navbar-brand" title="NexaEnergi">
                    <span class="ne-navbar__logo-wrap">
                        <img src="{{ asset('assets/branding/logo-ne-symbol.png') }}" alt="NexaEnergi">
                    </span>
                    <span class="ne-navbar__brand-text">
                        <strong>NexaEnergi</strong>
                        <span>Soluciones solares inteligentes</span>
                    </span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Abrir menú">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 align-items-lg-center">
                        <li class="nav-item">
                            <a class="nav-link navbar__option {{ request()->routeIs('crear_cotizacion') ? 'active' : '' }}"
                               href="{{ route('crear_cotizacion') }}">
                                <i class="fa-solid fa-house"></i> Inicio
                            </a>
                        </li>

                        @if (session()->has('cotizacion_id'))
                            <li class="nav-item">
                                <a class="nav-link navbar__option {{ request()->routeIs('cot_seleccionar_panel') ? 'active' : '' }}"
                                   href="{{ route('cot_seleccionar_panel') }}">
                                    <i class="fa-solid fa-solar-panel"></i> Paneles
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link navbar__option {{ request()->routeIs('cot_seleccionar_inversor') ? 'active' : '' }}"
                                   href="{{ route('cot_seleccionar_inversor') }}">
                                    <i class="fas fa-bolt"></i> Inversores
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link navbar__option {{ request()->routeIs('cotizaciones.*') ? 'active' : '' }}"
                                   href="{{ route('cotizaciones.index') }}">
                                    <i class="fa-solid fa-file-invoice-dollar"></i> Cotización
                                </a>
                            </li>
                        @endif

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle navbar__option {{ request()->routeIs('cot_cat_*', 'sys_usuarios.*') ? 'active' : '' }}"
                               href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-solid fa-list"></i> Catálogos
                            </a>
                            <ul class="dropdown-menu nexa-dropdown">
                                <li>
                                    <a class="dropdown-item" href="{{ route('cot_cat_tarifas.index') }}">
                                        <i class="fa-solid fa-tags"></i> Tarifas
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('cot_cat_clientes.index') }}">
                                        <i class="fa-solid fa-users"></i> Clientes
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('cot_cat_servicios.index') }}">
                                        <i class="fa-solid fa-screwdriver-wrench"></i> Servicios
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('cot_cat_categorias.index') }}">
                                        <i class="fa-solid fa-layer-group"></i> Categorías
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('cot_cat_productos.index') }}">
                                        <i class="fas fa-box-open"></i> Productos
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('cot_cat_productos_iniciales.index') }}">
                                        <i class="fa-solid fa-cart-shopping"></i> Productos Iniciales
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('cot_cat_factor_produccion_solar.index') }}">
                                        <i class="fa-solid fa-sun"></i> Factores Producción Solar
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('sys_usuarios.index') }}">
                                        <i class="fa-solid fa-user"></i> Usuarios
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>

                    @auth
                        <ul class="navbar-nav ms-lg-2">
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle navbar__option ne-navbar__user" href="#"
                                   role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa-solid fa-circle-user"></i>
                                    <span class="ne-navbar__user-meta d-none d-lg-inline-flex">
                                        <span>{{ Auth::user()->nombre ?? Auth::user()->email }}</span>
                                        <small>Sesión activa</small>
                                    </span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end nexa-dropdown">
                                    <li>
                                        <a class="dropdown-item {{ request()->routeIs('agent.index') ? 'active' : '' }}"
                                           href="{{ route('agent.index') }}">
                                            <i class="fa-solid fa-wand-magic-sparkles"></i> Asistencia IA
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item {{ request()->routeIs('agent.rendimiento') ? 'active' : '' }}"
                                           href="{{ route('agent.rendimiento') }}">
                                            <i class="fa-solid fa-chart-column"></i> Rendimiento
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item {{ request()->routeIs('agent.acciones') ? 'active' : '' }}"
                                           href="{{ route('agent.acciones') }}">
                                            <i class="fa-solid fa-list-check"></i> Acciones del agente
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="fa-solid fa-right-from-bracket"></i> Cerrar sesión
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    @endauth
                </div>
            </div>
        </nav>

        <main class="ne-app__main min-main">
            @yield('content')
        </main>

        {{-- Decorador lateral legado: se oculta para evitar duplicar el stepper contextual del cotizador --}}
        <section class="d-none align-items-center decoratorParent" aria-hidden="true">
            <div class="decorator d-flex flex-column justify-content-around align-items-center">
                <div class="decorator__element__disabled"></div>
                <div class="decorator__element__enabled"></div>
                <div class="decorator__element__disabled"></div>
            </div>
        </section>

        <footer class="ne-app__footer @yield('footerClassName')">
            @hasSection('footer')
                @yield('footer')
            @else
                <strong>NexaEnergi</strong> · Tecnología solar inteligente para un futuro sostenible
            @endif
        </footer>
    </div>
@endsection

@push('scripts')
@endpush
