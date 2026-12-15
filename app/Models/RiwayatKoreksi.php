<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatKoreksi extends Model
{
    protected $table = 'riwayat_koreksi';

    public const KATEGORI = [
        'typo_input'         => 'Typo input',
        'salah_satuan'       => 'Salah satuan',
        'salah_pasar'        => 'Salah pasar',
        'hasil_survei_ulang' => 'Hasil survei ulang',
        'lainnya'            => 'Lainnya',
    ];

    protected $fillable = [
        'data_harga_id', 'hasil_deteksi_id', 'user_id',
        'harga_lama', 'harga_baru',
        'alasan_kategori', 'alasan_catatan',
        'skor_sebelum', 'status_anomali_sebelum',
        'riwayat_analisis_ulang_id',
    ];

    protected $casts = [
        'harga_lama'   => 'decimal:2',
        'harga_baru'   => 'decimal:2',
        'skor_sebelum' => 'decimal:4',
    ];

    public function dataHarga(): BelongsTo
    {
        return $this->belongsTo(DataHarga::class)->withTrashed();
    }

    public function hasilDeteksi(): BelongsTo
    {
        return $this->belongsTo(HasilDeteksi::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function riwayatAnalisisUlang(): BelongsTo
    {
        return $this->belongsTo(RiwayatAnalisis::class, 'riwayat_analisis_ulang_id');
    }

    public function getLabelAlasanAttribute(): string
    {
        return self::KATEGORI[$this->alasan_kategori] ?? $this->alasan_kategori;
    }
}
