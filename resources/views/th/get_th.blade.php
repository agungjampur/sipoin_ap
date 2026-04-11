<x-admin-layout>
<div class="bg-white shadow rounded-lg p-6">
<div x-data="{ openModal:false, editModal:false, editData:{} }" class="max-w-5xl mx-auto">
    <!-- HEADER -->
     @if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif
    <div class="flex justify-between mb-4">
        <input type="text" placeholder="Search..." class="border p-2 rounded" onkeyup="window.location='?search='+this.value">
        <button @click="openModal=true" class="bg-blue-600 text-white px-4 py-2 rounded">+ Tambah</button>
    </div>
    <!-- TABLE -->
    <table class="border-collapse border border-gray w-full shadow shadow-lg rounded rounded-lg">
        <thead class="bg-gray-300">
        <tr>
            <th class="border border-gray-300">No</th>
            <th class="border border-gray-300 p-2">Kode Tahun Akademik</th>
            <th class="border border-gray-300">Nama Tahun Akademik</th>
            <th class="border border-gray-300">Status</th>
            <th class="border border-gray-300">Aksi</th>
        </tr>
        </thead>
        <tbody>
            @foreach($data as $d)
            <tr >
            <td class="border border-gray-400 p-2">{{ $loop->iteration + $data->firstItem()-1 }}</td>
            <td class="border border-gray-400 p-2">{{ $d->kode_thakad }}</td>
            <td class="border border-gray-400 p-2">{{ $d->nama_thakad }}</td>
            
            <td class="border border-gray-400 p-2"> 
                @if($d->status == 1)
                <span class="px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">
                    Aktif
                </span>
                @else
                <span class="px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">
                    Tidak Aktif
                </span>
                @endif</td>
            <td class="border border-gray-400 space-x-2 text-center">
                <div class="flex justify-center gap-2">
                    <button @click='editModal=true; editData=@json($d) ; console.log(editData)' class="bg-yellow-500 text-white px-2 py-1 rounded"> 
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4"> <path d="M13.488 2.513a1.75 1.75 0 0 0-2.475 0L6.75 6.774a2.75 2.75 0 0 0-.596.892l-.848 2.047a.75.75 0 0 0 .98.98l2.047-.848a2.75 2.75 0 0 0 .892-.596l4.261-4.262a1.75 1.75 0 0 0 0-2.474Z" /> <path d="M4.75 3.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h6.5c.69 0 1.25-.56 1.25-1.25V9A.75.75 0 0 1 14 9v2.25A2.75 2.75 0 0 1 11.25 14h-6.5A2.75 2.75 0 0 1 2 11.25v-6.5A2.75 2.75 0 0 1 4.75 2H7a.75.75 0 0 1 0 1.5H4.75Z" /> </svg>
                    </button>                
                <form action="{{ route('th.destroy',$d->id_thakad) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button class="bg-red-600 text-white px-2 py-1 rounded">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4"><path fill-rule="evenodd" d="M5 3.25V4H2.75a.75.75 0 0 0 0 1.5h.3l.815 8.15A1.5 1.5 0 0 0 5.357 15h5.285a1.5 1.5 0 0 0 1.493-1.35l.815-8.15h.3a.75.75 0 0 0 0-1.5H11v-.75A2.25 2.25 0 0 0 8.75 1h-1.5A2.25 2.25 0 0 0 5 3.25Zm2.25-.75a.75.75 0 0 0-.75.75V4h3v-.75a.75.75 0 0 0-.75-.75h-1.5ZM6.05 6a.75.75 0 0 1 .787.713l.275 5.5a.75.75 0 0 1-1.498.075l-.275-5.5A.75.75 0 0 1 6.05 6Zm3.9 0a.75.75 0 0 1 .712.787l-.275 5.5a.75.75 0 0 1-1.498-.075l.275-5.5a.75.75 0 0 1 .786-.711Z" clip-rule="evenodd" /></svg>
                    </button>
                </form></div>
            </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- PAGINATION -->
    <div class="mt-4">
    {{ $data->links() }}
    </div>
    <!-- MODAL CREATE -->
    <div x-show="openModal" class="fixed inset-0 bg-gray-200 bg-opacity-50 flex items-center justify-center">
        <div class="bg-white p-6 rounded w-120">
            <h2 class="text-lg font-bold mb-4">Tambah Sub Kategori</h2>
            <form action="{{route('th.store') }}" method="POST">
                @csrf
                <input type="text" name="kodethakad" class="w-full border p-2 mb-3" placeholder="Kode Tahun Akademik">
                <input type="text" name="namathakad" class="w-full border p-2 mb-3" placeholder="Nama Tahun Akademik">
                <div class="flex justify-end gap-2">
                    <button type="button" @click="openModal=false">Batal</button>
                    <button class="bg-blue-600 text-white px-3 py-1 rounded">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    <!-- MODAL EDIT -->
    <div x-show="editModal" class="fixed inset-0 bg-gray-200 bg-opacity-90 flex items-center justify-center">
        <div class="bg-white p-6 rounded w-120">
            <h2 class="text-lg font-bold mb-4">Edit Sub Kategori</h2>
            <form :action="'/th/'+editData.id_thakad" method="POST">
                @csrf
                @method('PUT')
                
                <input type="text" name="kodethakad" x-model="editData.kode_thakad" class="w-full border p-2 mb-3">
                <input type="text" name="namathakad" x-model="editData.nama_thakad" class="w-full border p-2 mb-3">
                <div class="flex justify-end gap-2">
                    <button type="button" @click="editModal=false">Batal</button>
                    <button class="bg-green-600 text-white px-3 py-1 rounded">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
</x-admin-layout>