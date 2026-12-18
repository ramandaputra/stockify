<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            if (!Schema::hasColumn('transaksis', 'status')) {
                $table->string('status', 20)->default('selesai')->after('total_bayar');
            }
            if (!Schema::hasColumn('transaksis', 'alasan_batal')) {
                $table->string('alasan_batal', 255)->nullable()->after('status');
            }
            if (!Schema::hasColumn('transaksis', 'dibatalkan_oleh')) {
                $table->foreignId('dibatalkan_oleh')->nullable()->after('alasan_batal')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('transaksis', 'dibatalkan_pada')) {
                $table->timestamp('dibatalkan_pada')->nullable()->after('dibatalkan_oleh');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            if (Schema::hasColumn('transaksis', 'dibatalkan_oleh')) {
                $table->dropConstrainedForeignId('dibatalkan_oleh');
            }
            $dropCols = array_values(array_filter(
                ['status', 'alasan_batal', 'dibatalkan_pada'],
                fn ($col) => Schema::hasColumn('transaksis', $col)
            ));
            if (!empty($dropCols)) {
                $table->dropColumn($dropCols);
            }
        });
    }
};
