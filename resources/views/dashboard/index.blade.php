
<x-admin-layout>
<h2 class="text-2xl font-bold mb-6">
    Dashboard Sistem Poin
</h2>
<div class="space-y-6">
    <!-- row 1card KPI-->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded shadow shadow-lg rounded-xl">
            <h3 class="text-gray-500">Total Mahasiswa</h3>
            <p class="text-3xl font-bold">{{$totalMhs}}</p>
        </div>

        <div class="bg-white p-6 rounded shadow shadow-lg rounded-xl">
            <h3 class="text-gray-500">Total Dosen</h3>
            <p class="text-3xl font-bold">{{$totalDsn}}</p>
        </div>

        <div class="bg-white p-6 rounded shadow shadow-lg rounded-xl">
            <h3 class="text-gray-500">Total Aktivitas</h3>
            <p class="text-3xl font-bold">18</p>
        </div>

        <div class="bg-white p-6 rounded shadow shadow-lg rounded-xl">
            <h3 class="text-gray-500">Total Poin</h3>
            <p class="text-3xl font-bold">3240</p>
        </div>
    </div>
    <!-- row 2 chart-->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- chart -->
        <div class="bg-white p-6 rounded shadow shadow-lg rounded-xl">
            <h3 class="text-lg font-semibold mb-4">Mahasiswa per Prodi</h3>
            <canvas id="chartProdi"></canvas>
        </div>

        <div class="bg-white p-6 rounded shadow shadow-lg rounded-xl">
            <h3 class="mb-4 font-semibold">Trend Aktivitas</h3>
            <div class="h-80"><canvas id="chartTrend"></canvas></div>
        </div>
    </div>
    <!-- row 3 chart-->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Pie Chart -->
        <div class="bg-white p-6 rounded shadow shadow-lg rounded-xl">
            <h3 class="mb-4 font-semibold">Distribusi Kategori</h3>
            <div class="h-80"><canvas id="chartPie"></canvas></div>
        </div>
        <!-- Trend -->
        <div class="bg-white p-6 rounded shadow shadow-lg rounded-xl">
            <h3 class="mb-4 font-semibold">Trend Aktivitas</h3>
            
        </div>
        <div class="bg-white p-6 rounded shadow shadow-lg rounded-xl">
            <h3 class="mbb-4 font-semibold">Top Mahasiswa</h3>
            <table class="w-full">
                <thead class="border-b">
                    <tr>
                    <th class="p-2 text-left">Nama</th>
                    <th class="p-2 text-left">Prodi</th>
                    <th class="p-2 text-left">Poin</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b hover:bg-gray-50">
                    <td class="p-2">Krispianus</td>
                    <td class="p-2">SI</td>
                    <td class="p-2 font-semibold text-blue-600">1000</td>
                    </tr>
                    <tr class="border-b hover:bg-gray-50">
                    <td class="p-2">Mahadewa</td>
                    <td class="p-2">Sipil</td>
                    <td class="p-2 font-semibold text-blue-600">800</td>
                    </tr>
                    <tr class="border-b hover:bg-gray-50">
                    <td class="p-2">Angga</td>
                    <td class="p-2">Mesin</td>
                    <td class="p-2 font-semibold text-blue-600">750</td>
                    </tr>
                    <tr class="border-b hover:bg-gray-50">
                    <td class="p-2">Sanji</td>
                    <td class="p-2">Manajemen</td>
                    <td class="p-2 font-semibold text-blue-600">570</td>
                    </tr>
                    <tr class="border-b hover:bg-gray-50">
                    <td class="p-2">Stevani</td>
                    <td class="p-2">Teknologi Pangan</td>
                    <td class="p-2 font-semibold text-blue-600">500</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('chartProdi');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($mhsbyProd->pluck('nama_prodi')) !!},
        datasets: [{
            label: 'Jumlah Mahasiswa',
            data: {!! json_encode($mhsbyProd->pluck('total')) !!},
            backgroundColor: '#3b82f6'
        }]
    }
});
</script>
<script>

const pieCtx = document.getElementById('chartPie');

new Chart(pieCtx, {
    type: 'doughnut',
    data: {
        labels: ['Organisasi', 'Kepanitiaan' ,'Kejuaraan', 'Seminar', 'Penelitian'], // dummy prodi
        datasets: [{
            data: [120, 90, 10, 75, 25], // dummy jumlah mahasiswa
            backgroundColor: [
                '#3b82f6', // biru
                '#2a5eb3', // biru
                '#10b981', // hijau
                '#f59e0b', // kuning
                '#ef4444'  // merah
            ]
        }]
    }
});
</script>
<script>

const trendCtx = document.getElementById('chartTrend');

new Chart(trendCtx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
        datasets: [{
            label: 'Jumlah Aktivitas',
            data: [5, 10, 8, 15, 20, 18],
            borderColor: '#3b82f6',
            backgroundColor: 'rgba(59,130,246,0.2)',
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: true
            }
        }
    }
});

</script>
@endpush
</x-admin-layout>