<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JejakPerubahan extends Model
{
    protected $table = 'jejak_perubahan';

    protected $fillable = [
        'waktu',
        'pengguna_id',
        'tabel',
        'aksi',
        'nilai_lama',
        'nilai_baru',
        'alasan',
    ];

    protected $casts = [
        'waktu' => 'datetime',
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public static function catat(?int $penggunaId, string $tabel, string $aksi, ?string $lama, ?string $baru, ?string $alasan = null): void
    {
        self::create([
            'waktu' => now(),
            'pengguna_id' => $penggunaId,
            'tabel' => $tabel,
            'aksi' => $aksi,
            'nilai_lama' => $lama,
            'nilai_baru' => $baru,
            'alasan' => $alasan,
        ]);
    }
}
