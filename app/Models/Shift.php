<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    protected $table = 'shift';

    protected $fillable = [
        'kasir_id',
        'waktu_buka',
        'waktu_tutup',
        'modal_awal',
        'uang_fisik',
        'selisih',
        'terkunci',
        'kas_kecil',
        'catatan_kas_kecil',
        'catatan_klarifikasi',
    ];

    protected $casts = [
        'waktu_buka' => 'datetime',
        'waktu_tutup' => 'datetime',
        'terkunci' => 'boolean',
    ];

    public function kasir()
    {
        return $this->belongsTo(Pengguna::class, 'kasir_id');
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'shift_id');
    }
}
