<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Aktivitas extends Model
{
    protected $table = 'tb_aktifitas';
    protected $primaryKey = 'id_aktifitas';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'id_aktifitas',
        'id_mhs',
        'id_sub',
        'id_thakad',
        'judul',
        'deskripsi',
        'poin',
        'status',
        'tanggal',
        'url_dokumen',
        'validated_by',
        'validated_at',
        'catatan'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model){
            $model->id_aktifitas = Str::uuid();
        });
    }

    public function subkategori()
    {
        return $this->belongTo(Subkategori::class,'id_sub','id_sub');
    }

    public function mhs()
    {
        return $this->belongTo(Mhs::class,'id_mhs','id_mhs');
    }

    public function thakad()
    {
        return $this->belongTo(Thakad::class,'id_thakad','id_thakad');
    }
}
