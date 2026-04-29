<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Atribut yang boleh diisi (Mass Assignment)
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * Atribut yang harus disembunyikan saat data dipanggil
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting data (Pengubahan tipe data otomatis)
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        // 'password' => 'hashed' DIHAPUS karena Laravel 9 belum mendukung fitur ini
    ];

    /**
     * Relasi ke tabel Report
     */
    public function reports()
    {
        return $this->hasMany(Report::class);
    }
}