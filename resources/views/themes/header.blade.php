<header x-data="{open:false}" class="bg-gray-900 p-2 text-white font-sans">
    <div class="max-w-7xl mx-auto flex items-center p-4">
        <div class="flex-1 font-bold">SIPOIN</div>
        <nav class="flex-1 flex justify-center space-x-6">
            <a href="/dashboard" class="{{ request()->routeIs('dash*')? 'text-yellow-400':'hover:text-gray-300'}}">Dashboard</a>
            <a href="/dosen" class="{{ request()->is('dosen*')? 'text-yellow-400':'hover:text-gray-300'}}">Dosen</a>
            <a href="{{route ('mhs')}}" class="{{ request()->is('mhs*')? 'text-yellow-400':'hover:text-gray-300'}}">Mahasiswa</a>
            <a href="{{route ('prodi')}}" class="{{ request()->is('prodi*')? 'text-yellow-400':'hover:text-gray-300'}}">Prodi</a>
            <div class="relative" x-data="{dropdown:false}">
            <button @click="dropdown=!dropdown"
                    class="hover:text-gray-300 flex items-center gap-1">
                    Pengaturan
                    <span>▾</span>
            </button>
            <div x-show="dropdown"
                     @click.outside="dropdown=false"
                     class="absolute left-0 mt-2 w-40 bg-white text-gray-800 rounded shadow-lg">
                    <a href="/kategori" class="block px-4 py-2 hover:bg-gray-100">Kategori Aktifitas</a>
                    <a href="/sub" class="block px-4 py-2 hover:bg-gray-100">Jenis Aktivitas</a>
                    <a href="/th" class="block px-4 py-2 hover:bg-gray-100">Tahun Akademik</a>
                    <a href="/aktivitas" class="block px-4 py-2 hover:bg-gray-100">Input Aktivitas</a>
            </div>
            </div>
            <a href="#" class="{{ request()->is('poin*') ? 'text-yellow-400' : 'hover:text-gray-300' }}">Poin</a>
            <a href="#" class="{{ request()->is('poin*') ? 'text-yellow-400' : 'hover:text-gray-300' }}">User</a>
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
        <a href="/" class="block hover:text-gray-300">Dashboard</a>
        <a href="/dosen" class="block hover:text-gray-300">Dosen</a>
        <a href="{{ route('mhs') }}" class="block hover:text-gray-300">Mahasiswa</a>
        <a href="{{ route('prodi') }}" class="block hover:text-gray-300">Prodi</a>
        <a href="#" class="block hover:text-gray-300">Aktivitas</a>
        <a href="#" class="block hover:text-gray-300">Poin</a>
        <hr class="border-gray-700">
        <a href="/logout" class="block text-red-400">Logout</a>
    </div>
</header>
