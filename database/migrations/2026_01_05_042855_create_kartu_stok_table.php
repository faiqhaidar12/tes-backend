<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kartu_stok', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');

            $table->integer('masuk')->default(0);
            $table->integer('keluar')->default(0);

            $table->integer('masuk_rp')->default(0);
            $table->integer('keluar_rp')->default(0);

            $table->integer('saldo_qty')->default(0);
            $table->integer('saldo_rp')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kartu_stok');
    }
};
