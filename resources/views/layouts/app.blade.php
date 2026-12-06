<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $companySettings->displayName())</title>
    @if ($companySettings->favicon_emoji)
        <link rel="icon"
            href="{{ asset('storage/' . $companySettings->favicon_emoji) }}?v={{ optional($companySettings->updated_at)->timestamp }}">
    @else
        <link rel="icon"
            href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🏢</text></svg>">
    @endif
    {{-- Make the site's currency symbol available to every inline script (e.g. Chart.js tooltips) without re-passing it per view. --}}
    <meta name="currency-symbol" content="{{ $companySettings->currency_symbol }}">

    {{-- Apply saved theme BEFORE paint to avoid a flash of the wrong theme --}}
    <script>
        (function() {
            try {
                var saved = localStorage.getItem('dms-theme');
                if (saved === 'dark' || saved === 'light') {
                    document.documentElement.setAttribute('data-bs-theme', saved);
                }
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>

<body>

    <div class="app-shell">
        <div class="sidebar-backdrop d-lg-none" data-sidebar-toggle></div>

        @include('layouts.partials.sidebar')

        <div class="main-content">
            @include('layouts.partials.topbar')

            <main class="page-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert" data-auto-dismiss>
                        <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert" data-auto-dismiss>
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>

</html>
