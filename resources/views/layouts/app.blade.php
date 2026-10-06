<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="no-js">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#5B2A86">

        <title>@yield('title', config('app.name', 'Koopik'))</title>
        <meta name="description" content="@yield('meta_description', 'Koopik modernises school cooperative management.')">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

        <script>document.documentElement.classList.remove('no-js');</script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        @include('partials.navbar')
        <main>
            @yield('content')
            {{ $slot ?? '' }}
        </main>
        @include('partials.footer')
    </body>
</html>
