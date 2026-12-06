<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use Notifiable;

    protected $table = 'pengguna';

    protected $fillable = [
        'nama',
        'username',
        'password_hash',
        'peran',
        'pemasok_id',
        'aktif',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function pemasok()
    {
        return $this->belongsTo(Pemasok::class, 'pemasok_id');
    }

    public function labelPeran(): string
    {
        return match ($this->peran) {
            'pemilik' => 'Pemilik',
            'admin_gudang' => 'Admin Gudang',
            'kasir' => 'Kasir',
            'pemasok' => 'Pemasok',
            default => ucfirst($this->peran),
        };
    }
}
