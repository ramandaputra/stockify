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
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kasir_id')->constrained('users');
            $table->enum('metode_pembayaran', ['Tunai', 'Debit', 'Transfer', 'Gofood', 'Grab', 'Shopee Food']);
            $table->integer('total_bayar');
            $table->timestamps(); // otomatis mencatat waktu transaksi di created_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
