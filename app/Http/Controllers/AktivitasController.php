<?php

namespace App\Http\Controllers;

use App\Models\Aktivitas;
use App\Models\AktivitasLog;
use App\Models\AktivitasView;
use App\Models\SubKategori;
use App\Models\Thakad;
use App\Models\Mhs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AktivitasController extends Controller
{
    public function index(Request $request)
    {
        $mhs = Mhs::select('id_mhs','nama_mhs')->get();
        $sub = SubKategori::all();
        $th = Thakad::select('id_thakad','nama_thakad')->get();
        //$data = AktivitasView::all();
        //$data = AktivitasView::
        $query = AktivitasView::query();
        if ($request->search) {
            $query->where('nama_mhs','like','%' . $request->search .'%');
        }
        $data = $query->paginate(10)->withQueryString();
        return view('aktivitas.get_aktivitas',compact('data','mhs','sub','th'));
    }

    public function store(Request $request)
    {
        $sub = SubKategori::find($request->id_sub);
    
        //dd($request->all());

        Aktivitas::create([
            'id_aktifitas' => Str::uuid(),
            'id_mhs' => $request->id_mhs,
            'id_thakad' => $request->id_thakad,
            'id_sub' => $request->id_sub,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'poin' => $sub->poin,
            'status' => 'pending',
            'tanggal' => now(),
            'url_dokumen' => $request->url_dokumen
        ]);
        
        return back()->with('success','Data Aktivitas berhasil disimpan');
    }

    public function edit(string $id)
    {
        $data = Aktivitas::findOrFail($id);
        return view('aktivitas.edit', compact('data'));
    }

    public function approve(Request $request, string $id)
    {
        $data = Aktivitas::findOrFail($id);
        //dd($request->all());
        $data->update([
            'status' => $request->status,
            'catatan' => $request->catatan,
            'validated_by' => auth()->user()->ref_id,
            'validated_at' => now()
        ]);

        AktivitasLog::create([
            'id_aktifitas' => $request->id_aktifitas,
            'id_mhs' => $request->id_mhs,
            'id_thakad' => $request->id_thakad,
            'id_sub' => $request->id_sub,
            'judul' => $request->judul,
            'poin' => $request->poin,
            'catatan' => $request->catatan,
            'status' => $request->status,
            'validated_by' => auth()->user()->ref_id,
            'validated_at' => now()
        ]);

        return redirect()->route('aktivitas.index')
            ->with('success', 'Aktivitas berhasil diapprove');
    }
}
