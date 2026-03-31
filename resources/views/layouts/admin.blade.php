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
                <a href="{{ route('admin.dashboard') }}" class="brand-mark">
                    <span class="brand-seal">BP</span>
                    <span>
                        <strong>{{ config('app.name', 'Barangay Portal') }}</strong>
                        <small>Admin panel</small>
                    </span>
                </a>

                <nav class="dashboard-nav">
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a href="{{ route('admin.residents.index') }}">Residents</a>
                    <a href="{{ route('admin.households.index') }}">Households</a>
                    <a href="{{ route('admin.documents.index') }}">Documents</a>
                    <a href="{{ route('resident.portal') }}">Resident side</a>
                    <a href="{{ route('admin.residents.create') }}" class="nav-cta">Add resident</a>
                    <form method="POST" action="{{ route('admin.logout') }}" class="inline-form">
                        @csrf
                        <button type="submit" class="nav-link-button">Logout</button>
                    </form>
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
