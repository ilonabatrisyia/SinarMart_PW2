<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    protected $fillable = [
        'nama_toko',
        'nama_singkat',
        'alamat_toko',
        'logo_path',
    ];

    public static function current(): self
    {
        return self::firstOrCreate([], [
            'nama_toko' => 'Toko Sinar Mart',
            'nama_singkat' => 'Sinar Mart',
            'alamat_toko' => 'Jl. Mawar No. 12, Kota Contoh',
        ]);
    }
}
