<!DOCTYPE html>
<html>
<head>
    <title>SIPOIN Admin</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    
</head>

<body class="bg-gray-100 min-h-screen flex flex-col">

    <!-- HEADER -->
    @include('themes.headermhs')

    <!-- CONTENT 
    <main class="container mx-auto mt-10">-->
    <main class="flex-1 max-w-7xl mx-auto w-full p-6">
        {{ $slot }}
    </main>

    <!-- FOOTER -->
    
    @include('themes.footer')
   
    @stack('scripts')
</body>
</html>

<!-- If you do not have a consistent goal in life, you can not live it in a consistent way. - Marcus Aurelius -->