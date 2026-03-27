<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Thakad extends Model
{
    protected $table = 'tb_thakad';
    protected $primaryKey = 'id_thakad';
    public $timestamps = true;
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = [
        'kode_thakad',
        'nama_thakad'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model){
            $model->id_thakad = Str::uuid();
        });
    }
}
