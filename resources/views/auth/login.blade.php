@extends('templates.layout')
@section('title', config('app.name', 'NexaEnergi') . ' - Iniciar sesión')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/nexaenergi-login.css') }}">
    <style>
        body {
            background-color: var(--ne-dark-deep) !important;
            margin: 0;
            padding: 0;
        }
    </style>
@endpush

@section('body')
    <div class="ne-login-page">
        <div class="ne-login-shell">
            <div class="ne-login-brand">
                <img
                    src="{{ asset('assets/branding/logo-nexaenergi-light.png') }}"
                    alt="NexaEnergi"
                    width="220"
                    height="auto"
                >
            </div>

            <div class="ne-login-card">
                <h1 class="ne-login-card__title">Bienvenido a NexaEnergi</h1>
                <p class="ne-login-card__subtitle">
                    Accede a tu plataforma de energía inteligente
                </p>

                @if ($errors->any())
                    <div class="ne-login-error" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}" id="neLoginForm" novalidate>
                    @csrf

                    <div class="ne-login-field">
                        <label class="ne-login-label" for="email">Usuario</label>
                        <span class="ne-login-field__icon" aria-hidden="true">
                            <i class="fa-solid fa-user"></i>
                        </span>
                        <input
                            class="ne-login-input"
                            autofocus
                            name="email"
                            id="email"
                            type="text"
                            value="{{ old('email') }}"
                            placeholder="Inserta tu usuario"
                            autocomplete="username"
                            required
                        >
                    </div>

                    <div class="ne-login-field">
                        <label class="ne-login-label" for="password">Contraseña</label>
                        <span class="ne-login-field__icon" aria-hidden="true">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input
                            class="ne-login-input"
                            name="password"
                            id="password"
                            type="password"
                            placeholder="Inserta tu contraseña"
                            autocomplete="current-password"
                            required
                        >
                        <button
                            type="button"
                            class="ne-login-toggle"
                            id="neTogglePassword"
                            aria-label="Mostrar contraseña"
                            aria-pressed="false"
                        >
                            <i class="fa-solid fa-eye" id="neTogglePasswordIcon"></i>
                        </button>
                    </div>

                    <button type="submit" class="ne-login-submit" id="neLoginSubmit">
                        <span class="ne-login-spinner" aria-hidden="true"></span>
                        <span>Iniciar sesión</span>
                        <i class="fa-solid fa-arrow-right ne-login-submit__arrow" aria-hidden="true"></i>
                    </button>
                </form>

                <p class="ne-login-foot">
                    <strong>NexaEnergi</strong> · Tecnología solar inteligente para un futuro sostenible
                </p>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const toggle = document.getElementById('neTogglePassword');
            const input = document.getElementById('password');
            const icon = document.getElementById('neTogglePasswordIcon');
            const form = document.getElementById('neLoginForm');
            const submit = document.getElementById('neLoginSubmit');

            if (toggle && input && icon) {
                toggle.addEventListener('click', function () {
                    const showing = input.type === 'text';
                    input.type = showing ? 'password' : 'text';
                    toggle.setAttribute('aria-pressed', showing ? 'false' : 'true');
                    toggle.setAttribute('aria-label', showing ? 'Mostrar contraseña' : 'Ocultar contraseña');
                    icon.classList.toggle('fa-eye', showing);
                    icon.classList.toggle('fa-eye-slash', !showing);
                });
            }

            if (form && submit) {
                form.addEventListener('submit', function () {
                    if (!form.checkValidity()) {
                        return;
                    }
                    submit.classList.add('is-loading');
                    submit.setAttribute('aria-busy', 'true');
                });
            }
        })();
    </script>
@endpush
