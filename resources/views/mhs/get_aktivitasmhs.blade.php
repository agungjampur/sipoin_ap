<x-mhs-layout>
<div class="bg-white shadow rounded-lg p-6">
<div x-data="{ openModal:false, editModal:false, detailModal:false ,editData:{}, detailData:{}}" class="max-w-5xl mx-auto">
    <!-- HEADER -->
     @if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif
    <div class="flex justify-between mb-4">
        <input type="text" placeholder="Search..." class="border p-2 rounded" onkeyup="window.location='?search='+this.value">
        <button @click="openModal=true" class="relative group bg-blue-600 text-white px-4 py-2 rounded">+ Tambah
            <span class="absolute bottom-full mb-2 hidden group-hover:block 
                        px-2 py-1 text-xs text-white bg-gray-800 rounded">
                Tambah Aktivitas
            </span>
        </button>
    </div>
    <!-- TABLE -->
    <table class="border-collapse border border-gray w-full shadow shadow-lg rounded rounded-lg">
        <thead class="bg-gray-300">
        <tr>
            <th class="border border-gray-300 p-2">No</th>
            <th class="border border-gray-300 p-2">Kategori</th>
            <th class="border border-gray-300 p-2">Aktivitas</th>
            <th class="border border-gray-300">Deskripsi</th>
            <th class="border border-gray-300">Tahun Akademik</th>
            <th class="border border-gray-300">Status</th>
            <th class="border border-gray-300">Aksi</th>
        </tr>
        </thead>
        <tbody>
            @foreach($aktivitas as $d)
            <tr >
            <td class="border border-gray-400 p-2">{{ $loop->iteration + $aktivitas->firstItem()-1 }}</td>
            <td class="border border-gray-400 p-2">{{ $d->nama_kategori}}</td>
            <td class="border border-gray-400 p-2">{{ $d->judul}}</td>
            <td class="border border-gray-400 p-2">{{ $d->deskripsi}}</td>
            <td class="border border-gray-400 p-2">{{ $d->nama_thakad}}</td>
            <td class="border border-gray-400 p-2">{{ $d->status}}</td>
            <td class="border border-gray-400 space-x-2 text-center">
                <div class="flex justify-center gap-2">
                <button @click='editModal=true; editData=@json($d) ; console.log(editData)' class="relative group bg-yellow-500 text-white px-2 py-1 rounded"> 
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4"> <path d="M13.488 2.513a1.75 1.75 0 0 0-2.475 0L6.75 6.774a2.75 2.75 0 0 0-.596.892l-.848 2.047a.75.75 0 0 0 .98.98l2.047-.848a2.75 2.75 0 0 0 .892-.596l4.261-4.262a1.75 1.75 0 0 0 0-2.474Z" /> <path d="M4.75 3.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h6.5c.69 0 1.25-.56 1.25-1.25V9A.75.75 0 0 1 14 9v2.25A2.75 2.75 0 0 1 11.25 14h-6.5A2.75 2.75 0 0 1 2 11.25v-6.5A2.75 2.75 0 0 1 4.75 2H7a.75.75 0 0 1 0 1.5H4.75Z" /> </svg>
                    <span class="absolute bottom-full mb-2 hidden group-hover:block 
                                 px-2 py-1 text-xs text-white bg-gray-800 rounded">
                                edit
                    </span>
                </button>
                <button @click='detailModal=true; detailData=@json($d) ; console.log(detailData)' class="relative group bg-orange-500 text-white px-2 py-1 rounded"> 
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4"> <path fill-rule="evenodd" d="M9.965 11.026a5 5 0 1 1 1.06-1.06l2.755 2.754a.75.75 0 1 1-1.06 1.06l-2.755-2.754ZM10.5 7a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" clip-rule="evenodd" /> </svg>
                    <span class="absolute bottom-full mb-2 hidden group-hover:block 
                                 px-2 py-1 text-xs text-white bg-gray-800 rounded">
                                detail
                    </span>
                </button>                  
                <form action="{{ route('th.destroy',$d->id_aktifitas) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button class="relative group bg-red-600 text-white px-2 py-1 rounded">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4"><path fill-rule="evenodd" d="M5 3.25V4H2.75a.75.75 0 0 0 0 1.5h.3l.815 8.15A1.5 1.5 0 0 0 5.357 15h5.285a1.5 1.5 0 0 0 1.493-1.35l.815-8.15h.3a.75.75 0 0 0 0-1.5H11v-.75A2.25 2.25 0 0 0 8.75 1h-1.5A2.25 2.25 0 0 0 5 3.25Zm2.25-.75a.75.75 0 0 0-.75.75V4h3v-.75a.75.75 0 0 0-.75-.75h-1.5ZM6.05 6a.75.75 0 0 1 .787.713l.275 5.5a.75.75 0 0 1-1.498.075l-.275-5.5A.75.75 0 0 1 6.05 6Zm3.9 0a.75.75 0 0 1 .712.787l-.275 5.5a.75.75 0 0 1-1.498-.075l.275-5.5a.75.75 0 0 1 .786-.711Z" clip-rule="evenodd" /></svg>
                    </button>
                </form>
                </div>
            </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- PAGINATION -->
    <div class="mt-4">
    {{ $aktivitas->links() }}
    </div>
    <!-- MODAL CREATE -->
    <div x-show="openModal" class="fixed inset-0 bg-gray-200 bg-opacity-20 flex items-center justify-center">
        <div class="bg-white p-6 rounded w-96">
            <h2 class="text-lg font-bold mb-4">Tambah Aktivitas</h2>
            <form action="{{ route('aktivitasmhs.store') }}" method="POST">
                @csrf
                <select type="text" name="id_sub" class="w-full border p-2 mb-3">
                    <option value="" required>--pilih kategori--</option>
                    @foreach($sub as $k)
                    <option value="{{ $k->id_sub }}">{{ $k->nama_subkategori }}</option>
                    @endforeach
                </select>
                <select type="text" name="id_thakad" class="w-full border p-2 mb-3">
                    <option value="" required>--pilih thakad--</option>
                    @foreach($th as $t)
                    <option value="{{ $t->id_thakad }}">{{ $t->nama_thakad }}</option>
                    @endforeach
                </select>
                <input type="text" name="judul" class="w-full border p-2 mb-3" placeholder="Nama Aktifitas" required>
                <input type="text" name="deskripsi" class="w-full border p-2 mb-3" placeholder="Deskripsi singkat" required>
                <input type="text" name="url_dokumen" class="w-full border p-2 mb-3" placeholder="Url Dokumen" required>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="openModal=false">Batal</button>
                    <button class="bg-blue-600 text-white px-3 py-1 rounded">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    <!-- MODAL EDIT -->
    <div x-show="editModal" class="fixed inset-0 bg-gray-200 bg-opacity-90 flex items-center justify-center">
        <div class="bg-white p-6 rounded w-96">
            <h2 class="text-lg font-bold mb-4">Edit Aktivitas</h2>
            <form :action="'/mhs/aktivitasmhs/'+editData.id_aktifitas" method="POST">
                @csrf
                @method('PUT')
                <select type="text" name="id_sub" x-model="editData.id_sub" class="w-full border p-2 mb-3">
                    @foreach($sub as $k)
                    <option value="{{ $k->id_sub }}">{{ $k->nama_subkategori }}</option>
                    @endforeach
                </select>
                <input type="text" name="judul" x-model="editData.judul" class="w-full border p-2 mb-3" placeholder="Nama Aktifitas">
                <input type="text" name="deskripsi" x-model="editData.deskripsi" class="w-full border p-2 mb-3" placeholder="Deskripsi singkat">
                <input type="text" name="url_dokumen" x-model="editData.url_dokumen" class="w-full border p-2 mb-3" placeholder="Url Dokumen">
                <div class="flex justify-end gap-2">
                    <button type="button" @click="editModal=false">Batal</button>
                    <button class="bg-blue-600 text-white px-3 py-1 rounded">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    <!-- MODAL DETAIL -->
    <div x-show="detailModal" class="fixed inset-0 bg-gray-200 bg-opacity-90 flex items-center justify-center">
        <div class="bg-white p-6 rounded w-96">
            <h2 class="text-lg font-bold mb-4">Detail Aktivitas</h2>
                <div class="mb-3">
                    <label class="block text-sm font-medium test-gray-700">Kategori</label>
                    <input type="text" name="" x-model="detailData.nama_kategori" class="w-full border p-2 mb-3 rounded" readonly>
                </div>
                <div class="mb-3">
                <label class="block text-sm font-medium test-gray-700">Judul</label>
                    <input type="text" name="judul" x-model="detailData.judul" class="w-full border p-2 mb-3 rounded" readonly>
                </div>
                <div class="mb-3">
                <label class="block text-sm font-medium test-gray-700">Deskripsi</label>
                    <input type="text" name="deskripsi" x-model="detailData.deskripsi" class="w-full border p-2 mb-3 rounded" readonly>
                </div>
                <div class="mb-3">
                <label class="block text-sm font-medium test-gray-700">Catatan</label>
                    <input type="text" name="" x-model="detailData.catatan" class="w-full border p-2 mb-3 rounded" placeholder="belum ada" readonly>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium test-gray-700">Tanggal aksi</label>
                    <input type="text" name="" x-model="detailData.validated_at" class="w-full border p-2 mb-3 rounded" placeholder="status masih pending" readonly>
                </div>
                <div class="flex justify-end gap-2">
                    <button class="bg-blue-600 text-white px-3 py-1 rounded" type="button" @click="detailModal=false">Tutup</button>
                </div>
        </div>
    </div>
</div>
</div>
</x-mhs-layout>