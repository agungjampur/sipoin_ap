<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HaloController extends Controller
{
    public function index()
    {
        //return view('welcome');
        return view('home');   
    //return "halo dari controller!";
    }
}
