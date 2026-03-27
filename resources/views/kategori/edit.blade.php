<x-admin-layout>
<div class="max-w-md mx-auto bg-white p-6 rounded shadow">
<h2 class="text-lg font-bold mb-4">Edit Kategori</h2>
<form action="{{ route('kategori.update',$data->id_kategori) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="text" name="nama_kategori" value="{{ $data->nama_kategori }}" class="w-full border p-2 rounded mb-3">
    <button class="bg-green-600 text-white px-4 py-2 rounded">Update</button>
</form>
</div>
</x-admin-layout>