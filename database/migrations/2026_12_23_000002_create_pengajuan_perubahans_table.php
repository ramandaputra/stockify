<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_perubahans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengaju_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('penyetuju_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('modul', 30); // 'bahan_baku' | 'menu_resep'
            $table->string('aksi', 20);  // 'tambah' | 'ubah' | 'hapus' | 'restock'
            $table->unsignedBigInteger('target_id')->nullable();
            $table->string('target_nama', 150);
            $table->string('ringkasan', 255);
            $table->json('payload')->nullable();
            $table->string('status', 20)->default('menunggu'); // 'menunggu' | 'disetujui' | 'ditolak'
            $table->string('catatan_owner', 255)->nullable();
            $table->timestamp('diproses_pada')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_perubahans');
    }
};
