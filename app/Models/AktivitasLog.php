<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AktivitasLog extends Model
{
    protected $table = 'tb_aktifitaslog';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $fillable = [
        'id_aktifitas',
        'id_thakad',
        'id_sub',
        'id_mhs',
        'judul',
        'poin',
        'status',
        'catatan',
        'validated_by',
        'validated_at'
    ];

    public function aktivitas()
    {
        return $this->belongsTo(Aktivitas::class,'id_aktifitas','id_aktifitas');
    }
}
