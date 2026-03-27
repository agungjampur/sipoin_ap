<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    //protected $table = 'tb_mhs';
    protected $table = 'tb_kategori';
    protected $fillable = ['id_kategori','nama_kategori','created_at'];
    protected $primaryKey = 'id_kategori';
    protected $keyType = 'string';
    public $timestamps = false;
    public $incrementing = false;
    public function subKategori()
    {
        return $this->hasMany(SubKategori::class);
    }
}

