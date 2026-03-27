<?php

namespace App\Http\Controllers;

use App\Models\SubKategori;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubKategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = SubKategori::with('kategori');
        if($request->search){
            $query->where('nama_subkategori','like','%'.$request->search.'%');
        }
        $data = $query->latest()->paginate(10);
        $kategori = Kategori::all();
        return view('sub_kat.get_subkategori', compact('data','kategori'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //SubKategori::create($request->all());
        //return redirect()->back()->with('success','Data berhasil disimpan');
        //$validatedData=$request->validate([
        $request->validate([
            'id_kategori'=>'required',
            'nama_subkategori'=>'required',
            'poin'=>'required|numeric'
        ]);
        //dd($validatedData);

        SubKategori::create([
            'id_sub' => Str::uuid(),
            //'id_kategori' => $validatedData['id_kategori'],
            //'nama_subkategori' => $validatedData['nama_subkategori'],
            //'poin' => $validatedData['poin'],
            'id_kategori' => $request->id_kategori,
            'nama_subkategori' => $request->nama_subkategori,
            'poin' => $request->poin
        ]);
        return back()->with('success','Data Sub Kategori berhasil disimpan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = SubKategori::findOrFail($id);
        $data->update([
            'id_kategori' => $request->id_kategori,
            'nama_subkategori' => $request->nama_subkategori,
            'poin' => $request->poin
        ]);

        return back()->with('success','Data Sub Kategori berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        SubKategori::findOrFail($id)->delete();
        return back()->with('success','Data Sub Kategori berhasil dihapus');
    }
}
