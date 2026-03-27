<x-admin-layout>
<div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-lg font-semibold mb-4">Data Mahasiswa</h2>
    <form method="GET" action="{{ route('mhs') }}" class="mb-4 flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari mahasiswa..." class="border p-2 rounded">
        <select name="prodi" class="border p-2 rounded">
            <option value="">--pilih--</option>
            @foreach($listProdi as $p)
            <option value="{{ $p }}" {{ request('prodi')==$p ?'selected': '' }}>{{ $p }}</option>
            @endforeach
        </select>
        <button class="bg-blue-600 text-white px-3 py-2 rounded">Cari</button>
    </form>
    <table class="border-collapse border border-gray w-full shadow shadow-lg rounded rounded-lg">
        <thead class="bg-gray-300">
        <tr>
            <th class="border border-gray-300 p-2">No</th>
            <th class="border border-gray-300 p-2">NIM</th>
            <th class="border border-gray-300 p-2">Nama Mahasiswa</th>
            <th class="border border-gray-300 p-2">Nama Prodi</th>
            <th class="border border-gray-300 p-2">Periode Masuk</th>
            <th class="border border-gray-300 p-2">Status</th>
            <th class="border border-gray-300 p-2">Aksi</th>
        </tr>
        </thead>
        @foreach($mhs as $d)
        <tr>
            <td class="border border-gray-400 p-2">{{ $loop->iteration + $mhs->firstItem()-1 }}</td>
            <td class="border border-gray-400 p-2">{{ $d->nim }}</td>
            <td class="border border-gray-400 p-2">{{ $d->nama_mhs }}</td>
            <td class="border border-gray-400 p-2">{{ $d->nama_prodi }}</td>
            <td class="border border-gray-400 p-2">{{ $d->periode_masuk }}</td>
            <td class="border border-gray-400 p-2">{{ $d->status_mhs }}</td>
            <td class="border border-gray-400 p-2">
                <div class="flex justify-center gap-2">
                <a href="{{ route('mhs.getdetail',$d->id_mhs) }}" class="bg-yellow-500 text-white px-3 py-1 rounded">  
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4"> <path d="M13.488 2.513a1.75 1.75 0 0 0-2.475 0L6.75 6.774a2.75 2.75 0 0 0-.596.892l-.848 2.047a.75.75 0 0 0 .98.98l2.047-.848a2.75 2.75 0 0 0 .892-.596l4.261-4.262a1.75 1.75 0 0 0 0-2.474Z" /> <path d="M4.75 3.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h6.5c.69 0 1.25-.56 1.25-1.25V9A.75.75 0 0 1 14 9v2.25A2.75 2.75 0 0 1 11.25 14h-6.5A2.75 2.75 0 0 1 2 11.25v-6.5A2.75 2.75 0 0 1 4.75 2H7a.75.75 0 0 1 0 1.5H4.75Z" /> </svg>
                </a></div>
            </td>
        </tr>
        @endforeach

    </table>
    <!-- PAGINATION -->
    <div class="flex justify-end mt-4">
        @if ($mhs->onFirstPage())
            <span class="px-3 py-1 bg-gray-200">Prev</span>
        @else
            <a href="{{ $mhs->previousPageUrl() }}" class="px-3 py-1 bg-gray-300">Prev</a>
        @endif
        @for ($i = max(1, $mhs->currentPage() - 2); 
        $i <= min($mhs->lastPage(), $mhs->currentPage() + 2); 
        $i++)
            <a href="{{ $mhs->url($i) }}"class="px-3 py-1 {{ $i == $mhs->currentPage() ? 'bg-blue-600 text-white' : 'bg-gray-200' }}">{{ $i }}</a>
        @endfor

        @if ($mhs->hasMorePages())
            <a href="{{ $mhs->nextPageUrl() }}" class="px-3 py-1 bg-gray-300">Next</a>
        @else
            <span class="px-3 py-1 bg-gray-200">Next</span>
        @endif
    </div>
</div>
</x-admin-layout>