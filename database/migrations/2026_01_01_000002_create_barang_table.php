<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('barang', function (Blueprint $table) {
            $table->string('kode', 20)->primary();
            $table->string('nama', 120);
            $table->string('kategori', 60)->default('Sembako');
            $table->string('satuan', 30)->default('pcs');
            $table->unsignedInteger('harga_beli');
            $table->unsignedInteger('harga_jual');
            $table->integer('stok')->default(0);
            $table->unsignedInteger('stok_minimum')->default(10);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};
