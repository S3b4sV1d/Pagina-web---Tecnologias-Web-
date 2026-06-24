{{-- resources/views/layouts/app.blade.php --}}

<!doctype html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Trux-up')</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- CSS principal via Vite --}}
    @vite(['resources/css/estilos.css', 'resources/css/accessibility.css'])

    {{-- Font Awesome --}}
    <script src="https://kit.fontawesome.com/4df0087ba8.js" crossorigin="anonymous"></script>

    @stack('styles')
</head>

<body>

    {{-- Skip link para accesibilidad (WCAG 2.4.1) --}}
    <a href="#main-content" class="a11y-skip-link">{{ __('accessibility.skip_to_content') }}</a>

    {{-- Header global --}}
    @include('partials.header')

    {{-- Contenido variable de cada página --}}
    <main id="main-content">
        @yield('content')
    </main>


    {{-- Boton flotante Admin --}}
    @auth
        @if(auth()->user()->rol_id === 1)
            <a href="{{ route('admin.dashboard') }}" class="admin-fab" title="{{ __('general.admin_panel') }}"
                aria-label="{{ __('general.admin_panel') }}">
                <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
            </a>
        @endif
    @endauth

    @include('partials.floating-menu')
    @include('partials.accessibility')
    @include('partials.chatbot')
    {{-- Footer global --}}
    @include('partials.footer')

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Scripts globales via Vite --}}
    <script>
        window.isAuthenticated = {{ auth()->check() ? 'true' : 'false' }};
        window.BASE_URL = "{{ url('/') }}";
    </script>
    @vite(['resources/js/app.js'])

    {{-- Scripts específicos de cada página --}}
    @stack('scripts')

    {{-- Manejo de Alertas de Sesión --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if(session('success'))
                showToast("{{ session('success') }}", 'success');
            @endif
            @if(session('status'))
                showToast("{{ session('status') }}", 'info');
            @endif
            @if(session('error'))
                showToast("{{ session('error') }}", 'danger');
            @endif
            @if($errors->any())
                showToast("{{ __('general.fix_errors') }}", 'warning');
            @endif
        });
    </script>

</body>

</html>