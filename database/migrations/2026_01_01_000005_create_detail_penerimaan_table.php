<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('detail_penerimaan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penerimaan_id')->constrained('penerimaan')->cascadeOnDelete();
            $table->string('kode_barang', 20);
            $table->foreign('kode_barang')->references('kode')->on('barang')->restrictOnDelete();
            $table->unsignedInteger('jumlah_faktur');
            $table->unsignedInteger('jumlah_baik');
            $table->unsignedInteger('jumlah_rusak')->default(0);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_penerimaan');
    }
};
