@extends('layouts.app')

@section('content')

<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">

<h2 class="text-xl font-bold mb-4">
Tambah Sub Kategori
</h2>

<form action="{{ route('subkategori.store') }}" method="POST">
@csrf

<!-- Kategori -->
<div class="mb-4">
<label class="block mb-1">Kategori</label>

<select name="kategori_id" class="w-full border p-2 rounded">
    @foreach($kategori as $k)
        <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
    @endforeach
</select>
</div>

<!-- Nama -->
<div class="mb-4">
<label class="block mb-1">Nama Sub</label>

<input type="text" name="nama_sub"
class="w-full border p-2 rounded"
placeholder="Contoh: Ketua BEM">
</div>

<!-- Poin -->
<div class="mb-4">
<label class="block mb-1">Poin</label>

<input type="number" name="poin"
class="w-full border p-2 rounded"
placeholder="100">
</div>

<!-- Button -->
<div class="flex justify-end">
<button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
Simpan
</button>
</div>

</form>

</div>

@endsection