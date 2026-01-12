<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SheCity India - Designing safer, inclusive cities for everyone')</title>
    <meta name="description" content="@yield('description', 'SheCity India is a citizen-led platform committed to reshaping how cities are designed, understood, and experienced.')">
    <meta name="keywords" content="urban planning, women safety, inclusive cities, city design, India">
    <meta name="author" content="SheCity India">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900" rel="stylesheet" />

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    @include('partials.header')
    
    <main class="min-h-screen">
        @yield('content')
    </main>
    
    @include('partials.footer')
    @include('partials.scroll-to-top')
</body>
</html>

