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
            <th class="border border-gray-300 p-2">No</th>
            <th class="border border-gray-300 p-2">Nama</th>
            <th class="border border-gray-300 p-2">Kategori</th>
            <th class="border border-gray-300">Tahun Akademik</th>
            <th class="border border-gray-300">Prodi</th>
            <th class="border border-gray-300">Status</th>
            <th class="border border-gray-300">Aksi</th>
        </tr>
        </thead>
        <tbody>
            @foreach($data as $d)
            <tr >
            <td class="border border-gray-400 p-2">{{ $loop->iteration + $data->firstItem()-1 }}</td>
            <td class="border border-gray-400 p-2">{{ $d->nama_mhs}}</td>
            <td class="border border-gray-400 p-2">{{ $d->nama_kategori}}</td>
            <td class="border border-gray-400 p-2">{{ $d->nama_thakad}}</td>
            <td class="border border-gray-400 p-2">{{ $d->nama_prodi}}</td>
            <td class="border border-gray-400 p-2">{{ $d->status}}</td>
            <td class="border border-gray-400 space-x-2 text-center">
                <a href="{{ route('aktivitas.edit',$d->id_aktifitas) }}" class="bg-yellow-500 text-white px-3 py-1 rounded"> Edit </a>
                <!--<button @click='editModal=true; editData=@json($d) ; console.log(editData)' class="bg-yellow-500 text-white px-2 py-1 rounded"> Detail</button>-->
                <form action="" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                <button class="bg-red-600 text-white px-2 py-1 rounded">Hapus</button>
                </form>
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
    <div x-show="openModal" class="fixed inset-0 bg-gray-200 bg-opacity-20 flex items-center justify-center">
        <div class="bg-white p-6 rounded w-96">
            <h2 class="text-lg font-bold mb-4">Tambah Sub Kategori</h2>
            <form action="{{ route('aktivitas.store') }}" method="POST">
                @csrf
                <select type="text" name="id_mhs" class="w-full border p-2 mb-3">
                    <option>--pilih mahasiswa--</option>
                    @foreach($mhs as $m)
                    <option value="{{ $m->id_mhs }}">{{ $m->nama_mhs }}</option>
                    @endforeach
                </select>
                <select type="text" name="id_sub" class="w-full border p-2 mb-3">
                    <option>--pilih kategori--</option>
                    @foreach($sub as $k)
                    <option value="{{ $k->id_sub }}">{{ $k->nama_subkategori }}</option>
                    @endforeach
                </select>
                <select type="text" name="id_thakad" class="w-full border p-2 mb-3">
                    <option>--pilih thakad--</option>
                    @foreach($th as $t)
                    <option value="{{ $t->id_thakad }}">{{ $t->nama_thakad }}</option>
                    @endforeach
                </select>
                <input type="text" name="judul" class="w-full border p-2 mb-3" placeholder="Nama Aktifitas">
                <input type="text" name="deskripsi" class="w-full border p-2 mb-3" placeholder="Deskripsi singkat">
                <input type="text" name="url_dokumen" class="w-full border p-2 mb-3" placeholder="Url Dokumen">
                <div class="flex justify-end gap-2">
                    <button type="submit" @click="openModal=false">Batal</button>
                    <button class="bg-blue-600 text-white px-3 py-1 rounded">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    <!-- MODAL EDIT -->
    <div x-show="editModal" class="fixed inset-0 bg-gray-200 bg-opacity-90 flex items-center justify-center">
        <div class="bg-white p-6 rounded w-120">
            <h2 class="text-lg font-bold mb-4">Edit Sub Kategori</h2>
            <form action="'/aktivitas/'+editData.id_sub" method="POST">
                @csrf
                <input type="text" name="judul" class="w-full border p-2 mb-3" placeholder="Nama Aktifitas">
                <select type="text" name="id_mhs" class="w-full border p-2 mb-3">
                    <option>--pilih mahasiswa--</option>
                    @foreach($mhs as $m)
                    <option value="{{ $m->id_mhs }}">{{ $m->nama_mhs }}</option>
                    @endforeach
                </select>
                <select type="text" name="id_sub" class="w-full border p-2 mb-3">
                    <option>--pilih kategori--</option>
                    @foreach($sub as $k)
                    <option value="{{ $k->id_sub }}">{{ $k->nama_subkategori }}</option>
                    @endforeach
                </select>
                <select type="text" name="id_thakad" class="w-full border p-2 mb-3">
                    <option>--pilih thakad--</option>
                    @foreach($th as $t)
                    <option value="{{ $t->id_thakad }}">{{ $t->nama_thakad }}</option>
                    @endforeach
                </select>
                <input type="text" name="judul" class="w-full border p-2 mb-3" placeholder="Nama Aktifitas">
                <input type="text" name="deskripsi" class="w-full border p-2 mb-3" placeholder="Deskripsi singkat">
                <input type="text" name="url_dokumen" class="w-full border p-2 mb-3" placeholder="Url Dokumen">
                <div class="flex justify-end gap-2">
                    <button type="submit" @click="openModal=false">Batal</button>
                    <button class="bg-blue-600 text-white px-3 py-1 rounded">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
</x-admin-layout>