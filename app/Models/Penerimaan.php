<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penerimaan extends Model
{
    protected $table = 'penerimaan';

    protected $fillable = [
        'no_faktur',
        'pemasok_id',
        'tanggal',
        'status_verifikasi',
        'status_bayar',
        'jatuh_tempo',
        'dibuat_oleh',
        'diverifikasi_oleh',
        'konfirmasi_pemasok',
        'waktu_konfirmasi_pemasok',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jatuh_tempo' => 'date',
        'konfirmasi_pemasok' => 'boolean',
        'waktu_konfirmasi_pemasok' => 'datetime',
    ];

    public function pemasok()
    {
        return $this->belongsTo(Pemasok::class, 'pemasok_id');
    }

    public function pembuat()
    {
        return $this->belongsTo(Pengguna::class, 'dibuat_oleh');
    }

    public function verifikator()
    {
        return $this->belongsTo(Pengguna::class, 'diverifikasi_oleh');
    }

    public function details()
    {
        return $this->hasMany(DetailPenerimaan::class, 'penerimaan_id');
    }
}