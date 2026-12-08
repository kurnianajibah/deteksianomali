<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatAnalisis extends Model
{
    use HasFactory;

    protected $table = 'riwayat_analisis';

    protected $fillable = [
        'user_id',
        'nama_model',
        'tanggal_mulai',
        'tanggal_selesai',
        'periode_awal',
        'periode_akhir',
        'total_data',
        'total_anomali',
        'status',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'datetime',
            'tanggal_selesai' => 'datetime',
            'periode_awal' => 'date',
            'periode_akhir' => 'date',
            'total_data' => 'integer',
            'total_anomali' => 'integer',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function hasilDeteksi()
    {
        return $this->hasMany(HasilDeteksi::class, 'riwayat_analisis_id');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'berhasil' => '<span class="badge bg-success">Berhasil</span>',
            'berjalan' => '<span class="badge bg-warning text-dark">Berjalan</span>',
            'gagal' => '<span class="badge bg-danger">Gagal</span>',
            default => '<span class="badge bg-secondary">' . e($this->status) . '</span>',
        };
    }
}

