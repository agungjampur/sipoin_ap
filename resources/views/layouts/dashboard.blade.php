<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sistem Poin Mahasiswa</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col">
    @include('themes.header')
    <main class="flex-1 max-w-7xl mx-auto w-full p-6">
        @yield('content')
    </main>

@stack('scripts')
</body>
@include('themes.footer')
</html>