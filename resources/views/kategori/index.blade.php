<x-admin-layout>
<div class="bg-white shadow rounded-lg p-6">
<div class="max-w-3xl mx-auto">

    @if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif
    <div class="flex justify-between mb-4">
            <input type="text" placeholder="Search..." class="border p-2 rounded" onkeyup="window.location='?search='+this.value">
            <button @click="openModal=true" class="bg-blue-600 text-white px-4 py-2 rounded">+ Tambah</button>
    </div>
    <table class="border-collapse border border-gray w-full bg-white shadow shadow-lg rounded rounded-lg">
        <thead class="bg-gray-100">
        <tr>    
            <th class="border border-gray-300 p-2 text-center">No</th>
            <th class="border border-gray-300 p-2 text-center">Nama Kategori Kegiatan</th>
            <th class="border border-gray-300 p-2 text-center">Aksi</th>
        </tr>
        </thead>
        <tbody>
        @foreach($data as $d)
        <tr class="border-t">
            <td class="border border-gray-400 p-2 text-center">{{ $loop->iteration + $data->firstItem()-1 }}</td>
            <td class="border border-gray-400 p-2">{{ $d->nama_kategori }}</td>
            <td class="border border-gray-400 p-2 text-center space-x-2"> 
                <a href="{{ route('kategori.edit',$d->id_kategori) }}" class="bg-yellow-500 text-white px-3 py-1 rounded"> Edit </a>
                <form action="{{ route('kategori.destroy',$d->id_kategori) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button onclick="return confirm('Yakin hapus?')" class="bg-red-600 text-white px-3 py-1 rounded">Hapus</button>
                </form> </td>
        </tr>
        @endforeach
        </tbody>
    </table>
    <!-- PAGINATION -->
    <div class="mt-4">
    {{ $data->links() }}
    </div>
</div>
</div>
</x-admin-layout>