<x-mhs-layout>
<div class="bg-white shadow rounded-lg p-6">
<div x-data="{ openModal:false, editModal:false, editData:{} }" class="max-w-5xl mx-auto">
    <!-- HEADER -->
    <div class="flex justify-between mb-4">
        <input type="text" placeholder="Search..." class="border p-2 rounded" onkeyup="window.location='?search='+this.value">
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
            <td class="border border-gray-400 space-x-2 text-center">{{ $d->poin}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- PAGINATION -->
    <div class="mt-4">
    {{ $aktivitas->links() }}
    </div>
</div>
</div>
</x-mhs-layout>