<?php

namespace App\Http\Controllers;
use App\Models\Mhs;
use App\Models\Aktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\AktivitasView;
use App\Models\SubKategori;
use App\Models\Thakad;


class DashMhsController extends Controller
{
    public function index()
    {
        $id = auth()->user()->ref_id;
        $data = Mhs::findOrFail($id);
        $total = AktivitasView::where('id_mhs', $id)
            ->where('status','approved')
            ->sum('poin');
        $pending = AktivitasView::where('id_mhs', $id)
            ->where('status','pending')
            ->count('id_mhs');
        $totalakm = AktivitasView::where('id_mhs', $id)
            ->where('status','approved')
            ->count('id_mhs');
        $aktivitas = AktivitasView::with('logs')
            ->where('id_mhs', $id)
            ->latest('tanggal')
            ->paginate(5);
            //->get();
        $chartd = DB::table('vaktivitas')
            ->select('nama_kategori',DB::raw('count(*) as total'))
            ->where('id_mhs',$id)
            ->where('status','approved')
            ->groupBy('nama_kategori')
            ->get();
        return view('dashboard.dashmhs',compact('data','aktivitas','total','chartd','totalakm','pending'));
    }

    public function getaktivitasmhs(Request $request)
    {
        $id = auth()->user()->ref_id;
        $sub = SubKategori::all();
        $th = Thakad::select('id_thakad','nama_thakad')
            ->where('status',1)
            ->get();
        $aktivitas = AktivitasView::with('logs')
            ->where('id_mhs', $id)
            ->where('status','!=','approved')
            ->latest('tanggal')
            ->paginate(5);
        $rekap = Aktivitas::where('id_mhs', $id)
            ->get();
        return view('mhs.get_aktivitasmhs', compact('aktivitas','sub','th'));
    }

    public function getrekapaktivitasmhs(Request $request)
    {
        $id = auth()->user()->ref_id;
        $sub = SubKategori::all();
        $th = Thakad::select('id_thakad','nama_thakad')
            ->where('status',1)
            ->get();
        $aktivitas = AktivitasView::with('logs')
            ->where('id_mhs', $id)
            ->where('status','approved')
            ->latest('tanggal')
            ->paginate(5);
        
        return view('mhs.get_rekapaktivitas', compact('aktivitas','sub','th'));
    }

    public function store(Request $request)
    {
        $sub = SubKategori::find($request->id_sub);
        $id = auth()->user()->ref_id;
        $th = Thakad::where('status', 1)
            ->value('id_thakad');
        //dd($request->all());
        Aktivitas::create([
            'id_aktifitas' => Str::uuid(),
            'id_mhs' => $id,
            'id_thakad' => $th,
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
        //$data = Aktivitas::findOrFail($id);
        //$data->update($request->all()); 
        //return back()->with('success','Data Aktivitas berhasil diubah');
    }

    public function update(Request $request, string $id)
    {
        $data = Aktivitas::findOrFail($id);
        $sub = SubKategori::find($request->id_sub);
        $data->update([
            'id_sub' => $request->id_sub,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'poin' => $sub->poin,
            'tanggal' => now(),
            'url_dokumen' => $request->url_dokumen
        ]);
        return back()->with('success','Data Aktivitas berhasil diubah');
    }

}
