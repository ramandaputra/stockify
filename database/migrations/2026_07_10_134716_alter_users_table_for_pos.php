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
        Schema::table('users', function (Blueprint $table) {
            // 1. Hapus index unique email terlebih dahulu agar tidak mengunci
            $table->dropUnique(['email']); 
            
            // 2. Baru drop kolom bawaan Laravel yang tidak kita pakai
            $table->dropColumn(['email', 'email_verified_at', 'password']); 
            
            // 3. Tambahkan kolom baru untuk POS kita
            $table->string('pin', 4)->unique();
            $table->enum('role', ['Owner', 'Shift Pagi', 'Shift Malam']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['pin', 'role']);
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
        });
    }
};
