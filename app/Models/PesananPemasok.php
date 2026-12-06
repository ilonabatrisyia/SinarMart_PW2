<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananPemasok extends Model
{
    protected $table = 'pesanan_pemasok';

    protected $fillable = [
        'no_pesanan', 'pemasok_id', 'kode_barang', 'jumlah_pesan',
        'catatan', 'status', 'dibuat_oleh', 'waktu_konfirmasi',
    ];

    protected $casts = [
        'waktu_konfirmasi' => 'datetime',
    ];

    public function pemasok()
    {
        return $this->belongsTo(Pemasok::class, 'pemasok_id');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'kode_barang', 'kode');
    }

    public function pembuat()
    {
        return $this->belongsTo(Pengguna::class, 'dibuat_oleh');
    }
}