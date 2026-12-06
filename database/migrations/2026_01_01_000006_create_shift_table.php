<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('shift', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kasir_id')->constrained('pengguna')->restrictOnDelete();
            $table->dateTime('waktu_buka');
            $table->dateTime('waktu_tutup')->nullable();
            $table->unsignedInteger('modal_awal')->default(0);
            $table->unsignedInteger('uang_fisik')->nullable();
            $table->integer('selisih')->nullable();
            $table->boolean('terkunci')->default(false);
            $table->unsignedInteger('kas_kecil')->default(0);
            $table->string('catatan_kas_kecil')->nullable();
            $table->text('catatan_klarifikasi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shift');
    }
};
