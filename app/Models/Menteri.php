<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menteri extends Model
{
    protected $table = 'menteris';

    protected $fillable = [
        'nama_menteri',
        'jabatan',
        'nama_kementerian',
        'tanggal_mulai',
        'tanggal_selesai',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];
}
