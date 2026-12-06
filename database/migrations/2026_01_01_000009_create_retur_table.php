<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('retur', function (Blueprint $table) {
            $table->id();
            $table->string('no_retur', 30)->unique();
            $table->foreignId('transaksi_id')->constrained('transaksi')->restrictOnDelete();
            $table->string('kode_barang', 20);
            $table->foreign('kode_barang')->references('kode')->on('barang')->restrictOnDelete();
            $table->unsignedInteger('jumlah');
            $table->text('alasan');
            $table->enum('tindakan', ['kembali_uang', 'tukar_barang'])->default('kembali_uang');
            $table->boolean('layak_jual')->default(false);
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->foreignId('dibuat_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->foreignId('disetujui_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retur');
    }
};
