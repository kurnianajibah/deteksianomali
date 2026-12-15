<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilDeteksi extends Model
{
    use HasFactory;

    protected $table = 'hasil_deteksi';

    protected $fillable = [
        'riwayat_analisis_id',
        'data_harga_id',
        'status_anomali',
        'skor_anomali',
        'harga_saat_deteksi',
        'status_pemeriksaan',
        'catatan_pemeriksaan',
        'diperiksa_oleh',
        'tanggal_pemeriksaan',
    ];

    protected function casts(): array
    {
        return [
            'skor_anomali' => 'float',
            'harga_saat_deteksi' => 'float',
            'tanggal_pemeriksaan' => 'datetime',
        ];
    }

    public function riwayatAnalisis()
    {
        return $this->belongsTo(RiwayatAnalisis::class, 'riwayat_analisis_id');
    }

    public function dataHarga()
    {
        return $this->belongsTo(DataHarga::class, 'data_harga_id')->withTrashed();
    }

    public function pemeriksa()
    {
        return $this->belongsTo(User::class, 'diperiksa_oleh');
    }

    public function riwayatKoreksi()
    {
        return $this->hasMany(RiwayatKoreksi::class, 'hasil_deteksi_id');
    }

    public function isAnomali(): bool
    {
        return $this->status_anomali === 'anomali';
    }

    public function getHargaTampilAttribute(): float
    {
        return (float) ($this->harga_saat_deteksi ?? $this->dataHarga?->harga ?? 0);
    }

    public function getStatusAnomaliBadgeAttribute(): string
    {
        if ($this->status_anomali === 'anomali') {
            return '<span class="badge bg-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i>Anomali</span>';
        }
        return '<span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i>Normal</span>';
    }

    public function getStatusPemeriksaanBadgeAttribute(): string
    {
        return match ($this->status_pemeriksaan) {
            'belum_diperiksa' => '<span class="badge bg-secondary">Belum Diperiksa</span>',
            'sesuai' => '<span class="badge bg-primary">Sesuai Pasar</span>',
            'perlu_tindak_lanjut' => '<span class="badge bg-warning text-dark">Perlu Tindak Lanjut</span>',
            'sudah_dikoreksi' => '<span class="badge bg-info text-dark">Sudah Dikoreksi</span>',
            default => '<span class="badge bg-secondary">' . e($this->status_pemeriksaan) . '</span>',
        };
    }
}

