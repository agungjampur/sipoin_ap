<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prodi;
class ProdiController extends Controller
{
    public function index()
    {
        $prodi = Prodi::all();
        return view('prodi.index', compact('prodi'));
    }

    public function getprodi(Request $request)
    {
        //$prodi = Prodi::all();
        $query = Prodi::query();
        if ($request->search) {
            $query->where('nama_prodi','like','%' . $request->search .'%');
        }
        $prodi = $query->paginate(5)->withQueryString();
        return view('prodi.prodi', compact('prodi'));
    }
}
