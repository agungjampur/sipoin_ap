<x-admin-layout>
    <!-- Card 1: Detail Mahasiswa 
    <div class="grid grid-cols-1 md:grid-cols-1 gap-6">    
        <div class="bg-white p-6 rounded shadow-lg rounded-xl">
            <div class="grid grid-cols-2 gap-4">
                <p><strong>NIM :</strong> {{ $data->nim }}</p>
                <p><strong>Prodi :</strong> {{ $data->nama_prodi }}</p>
                <p><strong>Nama :</strong> {{ $data->nama_mhs }}</p>
                <p><strong>Status :</strong> {{ $data->status_mhs }}</p>
            </div>
        </div>
    </div>--
    <hr class="my-6">-->

    <!-- Card 2: Chart -->
    <div class="grid grid-cols-1 md:grid-cols-[40%_60%] gap-6">
        <div class="bg-white p-6 rounded shadow-lg rounded-xl">
            <h3 class="text-lg font-semibold mb-4">Detail Aktivitas Mahasiswa</h3>
            <ul class="divide-y divide-gray-100 dark:divide-gray-800">
                <li class="flex items-start gap-5 py-2.5">
                    <span class="w-1/2 text-sm text-gray-500 sm:w-1/3 dark:text-gray-400">NIM</span>
                    <span class="w-1/2 text-sm text-gray-700 sm:w-2/3 dark:text-gray-900">{{ $data->nim }}</span>
                </li>
                <li class="flex items-start gap-5 py-2.5">
                    <span class="w-1/2 text-sm text-gray-500 sm:w-1/3 dark:text-gray-400">Nama</span>
                    <span class="w-1/2 text-sm text-gray-700 sm:w-2/3 dark:text-gray-900">{{ $data->nama_mhs }}</span>
                </li>
                <li class="flex items-start gap-5 py-2.5">
                    <span class="w-1/2 text-sm text-gray-500 sm:w-1/3 dark:text-gray-400">Prodi</span>
                    <span class="w-1/2 text-sm text-gray-700 sm:w-2/3 dark:text-gray-900">{{ $data->nama_prodi }}</span>
                </li>
                <li class="flex items-start gap-5 py-2.5">
                    <span class="w-1/2 text-sm text-gray-500 sm:w-1/3 dark:text-gray-400">Periode Masuk</span>
                    <span class="w-1/2 text-sm text-gray-700 sm:w-2/3 dark:text-gray-900">{{ $data->periode_masuk }}</span>
                </li>
                <li class="flex items-start gap-5 py-2.5">
                    <span class="w-1/2 text-sm text-gray-500 sm:w-1/3 dark:text-gray-400">Status</span>
                    <span class="w-1/2 text-sm text-gray-700 sm:w-2/3 dark:text-gray-900">{{ $data->status_mhs }}</span>
                </li>
                <li class="flex items-start gap-5 py-2.5">
                    <span class="w-1/2 text-sm text-gray-500 sm:w-1/3 dark:text-gray-400">Total Poin</span>
                    <span class="w-1/2 text-sm text-gray-700 sm:w-2/3 dark:text-gray-900">{{ $total }}</span>
                </li>
            </ul>
        </div>

        <div class="bg-white p-6 rounded shadow-lg rounded-xl">
            <h3 class="mb-4 font-semibold">Sebaran Aktivitas</h3>
            <canvas id="chartPie" class="w-64 h-64 mx-auto"></canvas>
        </div>
    </div>

    <hr class="my-6">

    <!-- Card 3: Tabel -->
    <div class="grid grid-cols-1 gap-6">
        <div class="bg-white p-6 rounded shadow-lg rounded-xl">
            <h3 class="text-lg font-semibold mb-4">Data Aktivitas Mahasiswa</h3>
            <table class="table-auto w-full border-collapse border border-gray-300">
                <thead>
                    <tr>
                        <th class="border px-4 py-2">Kategori</th>
                        <th class="border px-4 py-2">Aktivitas</th>
                        <th class="border px-4 py-2">Poin</th>
                        <th class="border px-4 py-2">Status</th>
                        <th class="border px-4 py-2">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($aktivitas as $item)
                        <tr>
                            <td class="border px-4 py-2">{{ $item->nama_kategori }}</td>
                            <td class="border px-4 py-2">{{ $item->judul }}</td>
                            <td class="border px-4 py-2">{{ $item->poin }}</td>
                            <td class="border px-4 py-2">{{ $item->status }}</td>
                            <td class="border px-4 py-2">{{ $item->tanggal }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@php
$labels = $chartd->pluck('nama_kategori');
$values = $chartd->pluck('total');
@endphp
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const pieCtx = document.getElementById('chartPie');
new Chart(pieCtx, {
    type: 'doughnut',
    data: {
        //labels: ['Organisasi', 'Kepanitiaan' ,'Kejuaraan', 'Seminar', 'Penelitian'], // dummy prodi
        labels: {!! json_encode($labels) !!},
        datasets: [{
            //data: [120, 90, 10, 75, 25], // dummy jumlah mahasiswa
            data: {!! json_encode($values) !!},
            backgroundColor: [
                '#3b82f6', // biru
                '#2a5eb3', // biru
                '#10b981', // hijau
                '#f59e0b', // kuning
                '#ef4444'  // merah
            ]
        }]
    },
    options: {
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>
@endpush
</x-admin-layout>