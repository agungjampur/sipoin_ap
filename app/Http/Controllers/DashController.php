<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Dash;
use App\Models\Dosen;
use App\Models\Mhs;

class DashController extends Controller
{
    public function index()
    {
        $dash = Dash::all();
        $totalMhs = Mhs::count();
        $totalDsn = Dosen::count();
        $mhsbyProd = DB::table('vmhsprod')
        ->select('nama_prodi', DB::raw('count(*) as total'))
        ->groupBy('nama_prodi')
        ->get();

        return view('dashboard.index', compact('dash','totalMhs','totalDsn','mhsbyProd'));
    }
}
