<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimoni extends Model
{
    protected $table = 'testimoni';
    protected $primaryKey = 'id_testimoni';

    protected $fillable = [
        'id_pelanggan',
        'nama_tampil',
        'rating',
        'isi',
        'tampil',
    ];

    protected $casts = [
        'tampil' => 'boolean',
    ];
}