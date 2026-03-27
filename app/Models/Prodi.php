<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    //protected $table = 'tb_dosen';
    protected $table = 'tb_prodi';
    protected $primaryKey = 'id_prodi';
    public $timestamps = false;
}

