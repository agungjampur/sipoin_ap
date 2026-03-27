@extends('layouts.app')
@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded shadow">
<h2 class="text-lg font-bold mb-4">Tambah Kategori</h2>
<form action="{{ route('kategori.store') }}" method="POST">
    @csrf
    <input type="text" name="nama_kategori" class="w-full border p-2 rounded mb-3" placeholder="Nama kategori">
    @error('nama_kategori')
    <p class="text-red-500 text-sm">{{ $message }}</p>
    @enderror
    <button class="bg-blue-600 text-white px-4 py-2 rounded"> Simpan</button>
</form>
</div>
@endsection