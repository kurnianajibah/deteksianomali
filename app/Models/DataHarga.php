<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DataHarga extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'data_harga';

    protected $fillable = [
        'komoditas_id',
        'pasar_id',
        'tanggal',
        'harga',
        'sumber_data',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'harga' => 'float',
            'harga_awal' => 'float',
            'sudah_dikoreksi' => 'boolean'
        ];
    }

    public function komoditas()
    {
        return $this->belongsTo(Komoditas::class, 'komoditas_id');
    }

    public function pasar()
    {
        return $this->belongsTo(Pasar::class, 'pasar_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function hasilDeteksi()
    {
        return $this->hasMany(HasilDeteksi::class, 'data_harga_id');
    }

    public function riwayatKoreksi()
    {
        return $this->hasMany(RiwayatKoreksi::class)->latest();
    }

    public function getFormattedHargaAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}

