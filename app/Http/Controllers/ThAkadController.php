<?php

namespace App\Http\Controllers;
use App\Models\Thakad;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ThAkadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //$data = Thakad::get();
        $query= Thakad::query();
        if ($request->search) {
            $query->where('nama_thakad','like','%' . $request->search .'%');
        }
        $data = $query->paginate(5);
        return view('th.get_th', compact('data'));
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
        //$validatedData=$request->validate([
        $request->validate([
            'kodethakad'=>'required',
            'namathakad'=>'required'
        ]);
        //dd($validatedData);
        Thakad::create([
            'id_thakad' => Str::uuid(),
            //'kode_thakad' => $validatedData['kodethakad'],
            //'nama_thakad' => $validatedData['namathakad']
            'kode_thakad' => $request->kodethakad,
            'nama_thakad' => $request->namathakad
        ]);
        return back()->with('success','Data Tahun Akademik berhasil disimpan');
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Thakad::findOrFail($id)->delete();
        return back()->with('success','Data Sub Kategori berhasil dihapus');
    }
}
