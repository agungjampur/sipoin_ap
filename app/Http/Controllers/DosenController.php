<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dosen;
use App\Models\Prodi;
use App\Models\Mhs;

class DosenController extends Controller
{
    public function index(Request $request)
    {
        //$dosen = Dosen::all();
        $query = Dosen::query();
        if ($request->search) {
            $query->where('nama_dosen','like','%' . $request->search .'%');
        }
        $dosen = $query->paginate(10)->withQueryString();
        return view('dosen.index', compact('dosen'));
    }

}
