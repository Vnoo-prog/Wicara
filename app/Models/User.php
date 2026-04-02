<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'nik',
        'nama',
        'username',
        'password',
        'telp',
        'level',
    ];

    public function pengaduans()
    {
        return $this->hasMany(Pengaduan::class);
    }

    public function tanggapans()
    {
        return $this->hasMany(Tanggapan::class);
    }
}