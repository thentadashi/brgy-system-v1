<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? config('app.name', 'Barangay Portal') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|plus-jakarta-sans:500,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="dashboard-shell">
            <header class="dashboard-header">
                <a href="{{ route('residents.index') }}" class="brand-mark">
                    <span class="brand-seal">BP</span>
                    <span>
                        <strong>{{ config('app.name', 'Barangay Portal') }}</strong>
                        <small>Residents module</small>
                    </span>
                </a>

                <nav class="dashboard-nav">
                    <a href="{{ url('/') }}">Landing page</a>
                    <a href="{{ route('residents.index') }}">Residents</a>
                    <a href="{{ route('documents.index') }}">Documents</a>
                    <a href="{{ route('residents.create') }}" class="nav-cta">Add resident</a>
                </nav>
            </header>

            <main class="dashboard-content">
                @if (session('success'))
                    <div class="alert-success">{{ session('success') }}</div>
                @endif

                @yield('content')
            </main>
        </div>
    </body>
</html>
