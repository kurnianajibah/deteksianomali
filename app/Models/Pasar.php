<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pasar extends Model
{
    use HasFactory;

    protected $table = 'pasar';

    protected $fillable = [
        'nama_pasar',
    ];

    public function dataHarga()
    {
        return $this->hasMany(DataHarga::class, 'pasar_id');
    }
}

