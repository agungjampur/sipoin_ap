<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    //protected $table = 'tb_dosen';
    protected $table = 'vdosen';
    protected $primaryKey = 'id_dosen';
    public $timestamps = false;
}

