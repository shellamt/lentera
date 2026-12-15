<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'nip',
        'pangkat_golongan',
        'no_hp',
        'jabatan',
        'foto',
        'role',
        'status',
        'password',
    ];

    public function getFotoUrlAttribute(): string
    {
        if (!empty($this->foto) && \Illuminate\Support\Facades\Storage::disk('public')->exists($this->foto)) {
            return asset('storage/' . $this->foto);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name ?? 'User') . '&background=0d3b66&color=ffffff&bold=true&size=256';
    }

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

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isUpt(): bool
    {
        return $this->isAdmin();
    }

    public function isTeknisi(): bool
    {
        return $this->role === 'teknisi';
    }

    public function isKepalaUpt(): bool
    {
        return $this->role === 'kepala_upt';
    }

    public function teknisi()
    {
        return $this->hasOne(Teknisi::class);
    }

    public function tugasTeknisis()
    {
        return $this->hasMany(TugasTeknisi::class, 'user_id');
    }

    public function laporanPekerjaans()
    {
        return $this->hasMany(LaporanPekerjaan::class, 'user_id');
    }
}

