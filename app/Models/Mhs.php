<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mhs extends Model
{
    //protected $table = 'tb_mhs';
    protected $table = 'vmhsprod';
    protected $primaryKey = 'id_mhs';
    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;
}

