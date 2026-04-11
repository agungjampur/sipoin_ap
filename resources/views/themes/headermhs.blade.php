<header x-data="{open:false}" class="bg-gray-900 p-2 text-white font-sans">
    <div class="max-w-7xl mx-auto flex items-center p-4">
        <div class="flex-1 font-bold">SIPOIN</div>
        <nav class="flex-1 flex justify-center space-x-6">
            <a href="/mhs/dashboard" class="{{ request()->routeIs('mhs.dashboard*')? 'text-yellow-400':'hover:text-gray-300'}}">Dashboard</a>
            <a href="/mhs/getaktivitasmhs" class="{{ request()->routeIs('mhs.getaktivitasmhs*')? 'text-yellow-400':'hover:text-gray-300'}}">Aktivitas</a>
            <a href="/mhs/getrekapaktivitasmhs" class="{{ request()->routeIs('mhs.rekap') ? 'text-yellow-400' : 'hover:text-gray-300' }}">Detail Poin</a>
        </nav>
        <div class="flex flex-1 justify-end">
            <!--<a href="" class="hover:text-red-400">Logout</a>-->
            <span class="mr-3">
                Welcome, {{ auth()->user()->name }}
            </span>  
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="bg-red-600 px-3 py-1 rounded hover:bg-red-700">
                    Logout
                </button>
            </form>
        </div>
        <button @click="open=!open" class="md:hidden">
            ☰
        </button>
    </div>
     <!-- Mobile Menu -->
    <div x-show="open" class="md:hidden bg-gray-800 px-4 pb-4 space-y-2">
        <a href="/mhs/dashboard" class="block hover:text-gray-300">Dashboard</a>
        <a href="/mhs/getaktivitasmhs" class="{{ request()->routeIs('mhs.getaktivitasmhs*')? 'text-yellow-400':'hover:text-gray-300'}}">Aktivitas</a>
        <hr class="border-gray-700">
        <a href="/logout" class="block text-red-400">Logout</a>
    </div>
</header>
