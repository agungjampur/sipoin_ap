
<x-admin-layout>
<div class="bg-white shadow rounded-lg p-6">
<h2 class="text-lg font-semibold mb-4">Data Dosen</h2>
<div class="flex justify-between mb-4">
        <input type="text" placeholder="Search..." class="border p-2 rounded" onkeyup="window.location='?search='+this.value">
        <button @click="openModal=true" class="bg-blue-600 text-white px-4 py-2 rounded">+ Tambah</button>
</div>
    <table class="border-collapse border border-gray w-full shadow shadow-lg rounded rounded-lg">
        <thead>
        <tr class="bg-gray-300">
            <th class="border border-gray-300 p-2">No</th>
            <th class="border border-gray-300 p-2">NIDN</th>
            <th class="border border-gray-300 p-2">Nama</th>
            <th class="border border-gray-300 p-2">Prodi</th>
            <th class="border border-gray-300 p-2">Aksi</th>
        </tr>
        </thead>
        <tbody>
        @foreach($dosen as $d)
        <tr class="border-b hover:bg-gray-50">
            <td class="p-2">{{ $loop->iteration + $dosen->firstItem()-1 }}</td>
            <td class="p-2">{{ $d->nidn }}</td>
            <td class="p-2">{{ $d->nama_dosen }}</td>
            <td class="p-2">{{ $d->nama_prodi }}</td>
            <td class="p-2">edit</td>
        </tr>
        @endforeach
        </tbody>
    </table>
    <div class="mt-4">
    {{ $dosen->links() }}
    </div>

</div>
</x-admin-layout>