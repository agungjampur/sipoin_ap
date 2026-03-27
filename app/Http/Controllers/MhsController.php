<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Mhs;
use App\Models\Aktivitas;
use App\Models\AktivitasLog;
use App\Models\AktivitasView;
use App\Models\Thakad;

class MhsController extends Controller
{
    public function index()
    {
        $mhs = Mhs::all();
        return view('mhs.index', compact('mhs'));
    }

    public function getmhs(Request $request)
    {
        $query = Mhs::query();
        if ($request->search) {
            $query->where('nama_mhs','like','%' . $request->search .'%');
        }
        //$mhs = Mhs::all();
        if ($request->prodi) {
            $query->where('nama_prodi',$request->prodi);
        }

        $mhs = $query->paginate(10)->withQueryString();
        $listProdi = Mhs::select('nama_prodi')
                    ->distinct()
                    ->orderBy('nama_prodi')
                    ->pluck('nama_prodi');

        return view('mhs.mhs', compact('mhs', 'listProdi'));
    }

    public function getdetail(string $id)
    {
        //$mhs = Mhs::select('id_mhs','nama_mhs')->get();
        //$th = Thakad::select('id_thakad','nama_thakad')->get();
        //$aktivitas = Aktivitas::findOrFail($id);
        $data = Mhs::findOrFail($id);
        $total = AktivitasView::where('id_mhs', $id)
            ->where('status','approved')
            ->sum('poin');
        $aktivitas = AktivitasView::with('logs')
            ->where('id_mhs', $id)
            //->latest()
            ->get();
        $chartd = DB::table('vaktivitas')
            ->select('nama_kategori',DB::raw('count(*) as total'))
            ->where('id_mhs',$id)
            ->where('status','approved')
            ->groupBy('nama_kategori')
            ->get();
        
        return view('mhs.detailmhs',compact('data','aktivitas','total','chartd'));
    }

}