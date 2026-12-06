<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('no_transaksi', 30)->unique();
            $table->string('kunci_idempoten', 80)->nullable()->unique();
            $table->foreignId('shift_id')->constrained('shift')->restrictOnDelete();
            $table->dateTime('waktu');
            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('diskon')->default(0);
            $table->unsignedInteger('total');
            $table->enum('metode_bayar', ['tunai', 'qris', 'transfer'])->default('tunai');
            $table->unsignedInteger('nominal_bayar');
            $table->unsignedInteger('kembalian')->default(0);
            $table->enum('status', ['lunas', 'diduga_duplikat'])->default('lunas');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
