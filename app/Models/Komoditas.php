<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Komoditas extends Model
{
    use HasFactory;

    protected $table = 'komoditas';

    protected $fillable = [
        'nama_bahan',
        'keterangan',
    ];

    public function dataHarga()
    {
        return $this->hasMany(DataHarga::class, 'komoditas_id');
    }
}

