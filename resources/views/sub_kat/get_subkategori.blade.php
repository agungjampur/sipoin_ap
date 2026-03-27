
<x-admin-layout>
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
            <th class="border border-gray-300 p-2">Kategori</th>
            <th class="border border-gray-300">Sub Aktifitas</th>
            <th class="border border-gray-300">Poin</th>
            <th class="border border-gray-300">Aksi</th>
        </tr>
        </thead>
        <tbody>
            @foreach($data as $d)
            <tr >
            <td class="border border-gray-400 p-2">{{ $d->kategori->nama_kategori }}</td>
            <td class="border border-gray-400 p-2">{{ $d->nama_subkategori }}</td>
            <td class="border border-gray-400 p-2">{{ $d->poin }}</td>
            <td class="border border-gray-400 space-x-2 text-center">
                <!--<button @click="editModal=true; editData={{ $d }}" class="bg-yellow-500 text-white px-2 py-1 rounded"> Edit</button>-->
                <button @click='editModal=true; editData=@json($d) ; console.log(editData)' class="bg-yellow-500 text-white px-2 py-1 rounded"> Edit</button>
                <form action="{{ route('sub.destroy',$d->id_sub) }}" method="POST" class="inline">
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
    <div x-show="openModal" class="fixed inset-0 bg-gray-200 bg-opacity-50 flex items-center justify-center">
        <div class="bg-white p-6 rounded w-120">
            <h2 class="text-lg font-bold mb-4">Tambah Sub Kategori</h2>
            <form action="{{ route('sub.store') }}" method="POST">
                @csrf
                <select name="id_kategori" class="w-full border p-2 mb-3">
                    <option>--pilih kategori--</option>
                    @foreach($kategori as $k)
                    <option value="{{ $k->id_kategori }}">{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
                <input type="text" name="nama_subkategori" class="w-full border p-2 mb-3" placeholder="Nama Aktifitas">
                <input type="number" name="poin" class="w-full border p-2 mb-3" placeholder="Poin">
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
            <form :action="'/sub/'+editData.id_sub" method="POST">
                @csrf
                @method('PUT')
                <select name="id_kategori" x-model="editData.id_kategori" class="w-full border p-2 mb-3">
                @foreach($kategori as $k)
                    <!--<option :selected="editData.kategori_id=='{{ $k->id_kategori }}'" value="{{ $k->id_kategori }}"> {{ $k->nama_kategori }} </option>-->
                    <option value="{{ $k->id_kategori }}"> {{ $k->nama_kategori }} </option>
                @endforeach
                </select>
                <input type="text" name="nama_subkategori" x-model="editData.nama_subkategori" class="w-full border p-2 mb-3">
                <input type="number" name="poin" x-model="editData.poin" class="w-full border p-2 mb-3">
                <div class="flex justify-end gap-2">
                    <button type="button" @click="editModal=false">Batal</button>
                    <button class="bg-green-600 text-white px-3 py-1 rounded">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
</x-admin-layout>