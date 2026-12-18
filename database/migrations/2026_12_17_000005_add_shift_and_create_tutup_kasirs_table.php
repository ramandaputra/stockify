<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->string('shift', 20)->default('Shift Pagi')->after('kasir_id');
        });

        Schema::create('tutup_kasirs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->date('tanggal');
            $table->string('shift', 20);
            $table->integer('jumlah_transaksi')->default(0);
            $table->integer('total_tunai')->default(0);
            $table->integer('total_non_tunai')->default(0);
            $table->integer('total_sistem')->default(0);
            $table->integer('uang_fisik')->default(0);
            $table->integer('selisih')->default(0);
            $table->text('catatan')->nullable();
            $table->timestamp('waktu_tutup');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tutup_kasirs');
        Schema::table('transaksis', function (Blueprint $table) {
            $table->dropColumn('shift');
        });
    }
};
