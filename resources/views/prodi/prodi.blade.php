<x-admin-layout>
<div class="bg-white shadow rounded-lg p-6">
<h2 class="text-lg font-semibold mb-4">Data Program Studi</h2>
    <div class="flex justify-between mb-4">
            <input type="text" placeholder="Search..." class="border p-2 rounded" onkeyup="window.location='?search='+this.value">
            <button @click="openModal=true" class="bg-blue-600 text-white px-4 py-2 rounded">+ Tambah</button>
    </div>
    <table class="border-collapse border border-gray w-full shadow shadow-lg rounded rounded-lg">
        <thead class="bg-gray-300">
        <tr>
            <th class="border border-gray-300 p-2">No</th>
            <th class="border border-gray-300 p-2">Nama Prodi</th>
            <th class="border border-gray-300 p-2">Aksi</th>
        </tr>
        </thead>
        <tbody>
        @foreach($prodi as $d)
        <tr>
            <td class="border border-gray-400 p-2">{{ $loop->iteration + $prodi->firstItem()-1 }}</td>
            <td class="border border-gray-400 p-2">{{ $d->nama_prodi }}</td>
            <td class="border border-gray-400 p-2">edit</td>
        </tr>
        @endforeach
        </tbody>
    </table>
    <div class="mt-4">
    {{ $prodi->links() }}
    </div>
</div>

</x-admin-layout>