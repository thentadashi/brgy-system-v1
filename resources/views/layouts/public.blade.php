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
        <div class="public-shell">
            <header class="site-header public-header">
                <a href="{{ route('home') }}" class="brand-mark">
                    <span class="brand-seal">BP</span>
                    <span>
                        <strong>{{ config('app.name', 'Barangay Portal') }}</strong>
                        <small>Resident side</small>
                    </span>
                </a>

                <nav class="site-nav">
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('resident.portal') }}">Resident portal</a>
                    <a href="{{ route('admin.login') }}" class="nav-cta">Admin login</a>
                </nav>
            </header>

            <main class="public-content">
                @yield('content')
            </main>
        </div>
    </body>
</html>
