<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashController;
use App\Http\Controllers\DashMhsController;
use App\Http\Controllers\MhsController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SubKategoriController;
use App\Http\Controllers\ThAkadController;
use App\Http\Controllers\AktivitasController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//Route::get('/dashboard', function () {
//    return view('dashboard');
//})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/',function(){
    return view('welcome');
});

Route::middleware(['auth','role:admin'])->group(function () {
    Route::get('/mhs',[MhsController::class, 'getmhs'])->name('mhs');
    Route::get('/prodi',[ProdiController::class, 'getprodi'])->name('prodi');
    Route::get('/dashboard',[DashController::class, 'index'])->name('dashboard');
    Route::get('/dosen',[DosenController::class, 'index'])->name('dosen');
    Route::get('/kategori',[KategoriController::class, 'index'])->name('kategori');
    Route::get('/aktivitas',[AktivitasController::class, 'index'])->name('aktivitas');
    Route::get('/th',[ThAkadController::class, 'index'])->name('th');
    Route::resource('kategori',KategoriController::class);
    Route::resource('sub',SubKategoriController::class);
    Route::resource('aktivitas',AktivitasController::class);
    Route::resource('th',ThAkadController::class);
    Route::get('/mhs/{id}/detail',[MhsController::class, 'getdetail'])->name('mhs.getdetail');
    Route::get('/sub',[SubKategoriController::class, 'index'])->name('sub');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/aktivitas/{id}/approve',[AktivitasController::class,'approve'])->name('aktivitas.approve');

});

Route::prefix('mhs')->middleware(['auth','role:mahasiswa'])->group(function () {
    Route::get('dashboard',[DashMhsController::class, 'index'])->name('mhs.dashboard');
    Route::get('getaktivitasmhs',[DashMhsController::class, 'getaktivitasmhs'])->name('mhs.getaktivitasmhs');
    Route::get('getrekapaktivitasmhs',[DashMhsController::class, 'getrekapaktivitasmhs'])->name('mhs.rekap');
    Route::resource('aktivitasmhs',DashMhsController::class);
});

require __DIR__.'/auth.php';
//require __DIR__.'/admin.php';
//require __DIR__.'/mhs.php';