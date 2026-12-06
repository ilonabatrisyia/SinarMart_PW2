<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengaturan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_toko', 100)->default('Toko Sinar Mart');
            $table->string('nama_singkat', 50)->default('Sinar Mart');
            $table->string('alamat_toko', 200)->default('Jl. Mawar No. 12, Kota Contoh');
            $table->string('logo_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan');
    }
};
