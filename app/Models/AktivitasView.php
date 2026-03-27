<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AktivitasView extends Model
{
    protected $table = 'vaktivitas';
    //protected $primaryKey = 'id_aktifitas';
    public $incrementing = false;
    protected $keyType = 'string';

    public function logs()
    {
        return $this->hasMany(AktivitasLog::class,'id_mhs','id_mhs');
    }

    public function mhs()
    {
        return $this->belongsTo(Mhs::class,'id_mhs','id_mhs');
    }

}
