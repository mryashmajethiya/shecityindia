<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin - SheCity India</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900" rel="stylesheet" />

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-50">
    <div class="min-h-screen flex flex-col">
        <!-- Minimal Top Nav -->
        <nav class="bg-white border-b border-gray-200 py-4 px-8 flex items-center justify-between">
            <div class="flex items-center gap-8">
                <span class="text-lg font-bold">Admin Panel</span>
                <div class="flex gap-6 text-sm font-medium">
                    <a href="{{ route('admin.dashboard') }}"
                        class="{{ request()->routeIs('admin.dashboard') ? 'text-primary-600' : 'text-gray-500 hover:text-gray-900' }}">Dashboard</a>
                    <a href="{{ route('admin.podcasts.index') }}"
                        class="{{ request()->routeIs('admin.podcasts.*') ? 'text-primary-600' : 'text-gray-500 hover:text-gray-900' }}">Podcasts</a>
                    <a href="{{ route('admin.resources.index') }}"
                        class="{{ request()->routeIs('admin.resources.*') ? 'text-primary-600' : 'text-gray-500 hover:text-gray-900' }}">Resources</a>
                </div>
            </div>
            <a href="{{ route('home') }}" class="text-sm text-gray-500 hover:text-gray-900">Back to Website →</a>
        </nav>

        <!-- Main Content -->
        <main class="py-12 flex-1">
            @yield('content')
        </main>

        <!-- Minimal Admin Footer -->
        <footer
            class="py-6 border-t border-gray-100 mt-auto px-8 flex flex-col md:flex-row justify-between items-center text-xs text-gray-400">
            <p>© {{ date('Y') }} SheCity India Admin Panel. All Rights Reserved.</p>
            <p class="mt-2 md:mt-0">Developed by <a href="https://qublet.in/" target="_blank"
                    class="text-gray-600 font-bold hover:text-primary-600 transition-colors">Qublet Technology LLP</a>
            </p>
        </footer>
    </div>
</body>

</html>