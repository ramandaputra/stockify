<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buka_kasirs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->date('tanggal');
            $table->string('shift', 20);
            $table->integer('kas_awal')->default(0);
            $table->text('catatan')->nullable();
            $table->timestamp('waktu_buka');
            $table->timestamps();
        });

        Schema::table('tutup_kasirs', function (Blueprint $table) {
            $table->integer('kas_awal')->default(0)->after('jumlah_transaksi');
        });
    }

    public function down(): void
    {
        Schema::table('tutup_kasirs', function (Blueprint $table) {
            $table->dropColumn('kas_awal');
        });
        Schema::dropIfExists('buka_kasirs');
    }
};
