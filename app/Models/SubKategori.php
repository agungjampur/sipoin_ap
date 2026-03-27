<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SubKategori extends Model
{
    protected $table = 'sub_kategori';
    protected $primaryKey = 'id_sub';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = true;
    protected $fillable = [
        'id_sub','id_kategori','nama_subkategori','poin'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->id_sub = Str::uuid();
        });
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori','id_kategori');
    }
}

