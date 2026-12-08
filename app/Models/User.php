<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'nama',
        'username',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function isOperator(): bool
    {
        return $this->role === 'operator';
    }

    public function isKepalaSeksi(): bool
    {
        return $this->role === 'kepala_seksi';
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'operator' => 'Operator',
            'kepala_seksi' => 'Kepala Seksi / Supervisor',
            default => ucfirst($this->role),
        };
    }

    public function dataHarga()
    {
        return $this->hasMany(DataHarga::class, 'created_by');
    }

    public function riwayatAnalisis()
    {
        return $this->hasMany(RiwayatAnalisis::class, 'user_id');
    }

    public function hasilPemeriksaan()
    {
        return $this->hasMany(HasilDeteksi::class, 'diperiksa_oleh');
    }
}