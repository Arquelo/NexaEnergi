@extends('templates.layout')

@section('body')
    <div class="ne-app">
        <nav class="navbar navbar-expand-lg ne-navbar">
            <div class="container-fluid">
                <a href="{{ url('/') }}" class="navbar-brand" title="NexaEnergi">
                    <span class="ne-navbar__logo-wrap">
                        <img src="{{ asset('assets/branding/logo-ne-symbol.png') }}" alt="NexaEnergi">
                    </span>
                    <span class="ne-navbar__brand-text">
                        <strong>NexaEnergi</strong>
                        <span>Soluciones solares inteligentes</span>
                    </span>
                </a>
            </div>
        </nav>

        <main class="ne-app__main min-main">
            @yield('content')
        </main>

        <section class="d-none d-lg-flex align-items-center decoratorParent">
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
