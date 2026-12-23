<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            if (!Schema::hasColumn('transaksis', 'tipe_pesanan')) {
                $table->string('tipe_pesanan', 20)->default('Dine In')->after('shift');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            if (Schema::hasColumn('transaksis', 'tipe_pesanan')) {
                $table->dropColumn('tipe_pesanan');
            }
        });
    }
};
