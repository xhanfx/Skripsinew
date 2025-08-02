<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="auth-status" content="{{ auth()->check() ? 'true' : 'false' }}"> {{-- auth check --}}
    <meta name="success-message" content="{{ session('success') }}"> {{-- success nessage container --}}

    <title>@yield('title', 'Nuansa Decoration')</title>

    {{-- Favicon --}}
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/logo.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex flex-col min-h-screen" content="widht=device-width, initial-scale=1">
    {{-- navbar --}}
    @include('layouts.navbar')

    {{-- konten --}}
    <div class="flex-grow">
        @yield('content')
    </div>

    {{-- Toast Container --}}
    <div id="toast-container" class="toast toast-top toast-end p-4 space-y-2 z-50 fixed top-20 right-4"></div>

    {{-- footer --}}
    @include('layouts.footer')
</body>

</html>
