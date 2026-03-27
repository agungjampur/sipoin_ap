<x-admin-layout>
<div class="max-w-md mx-auto bg-white p-6 rounded shadow">
<h2 class="text-lg font-bold mb-4">Validasi Aktivitas</h2>
    <form action="{{ route('aktivitas.approve',$data->id_aktifitas) }}" method="POST">
    @csrf
    <input name="id_aktifitas" value="{{ $data->id_aktifitas }}" class="w-full border p-2 rounded mb-3" >
    <input name="id_mhs" value="{{ $data->id_mhs }}" class="w-full border p-2 rounded mb-3" >
    <input name="id_thakad" value="{{ $data->id_thakad }}" class="w-full border p-2 rounded mb-3" >
    <input name="id_sub" value="{{ $data->id_sub }}" class="w-full border p-2 rounded mb-3" >
    <input name="poin" value="{{ $data->poin }}" class="w-full border p-2 rounded mb-3" >
    <input name="judul" value="{{ $data->judul }}" class="w-full border p-2 rounded mb-3" >
    <input name="" value="{{ $data->deskripsi }}" class="w-full border p-2 rounded mb-3" >
    <input name="Bukti" value="{{ $data->url_dokumen }}" class="w-full border p-2 rounded mb-3">
    <input type="text" name="catatan" value="{{ $data->catatan }}" class="w-full border p-2 rounded mb-3">
    <select name="status">
        <option value="">--Pilih--</option>
        <option value="approved">Approved</option>
        <option value="rejected">Rejected</option>
    </select>
    <button class="bg-green-600 text-white px-4 py-2 rounded">Submit</button>
    </form>

</div>
</x-admin-layout>