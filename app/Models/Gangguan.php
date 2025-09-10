<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gangguan extends Model
{
    protected $table = 'gangguan'; 
    protected $fillable = ['pelanggan', 'jenis_gangguan', 'tanggal', 'status'];
    public $timestamps = false;   
}
