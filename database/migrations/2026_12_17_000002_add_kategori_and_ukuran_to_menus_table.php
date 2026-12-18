<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->string('kategori', 50)->default('Coffee')->after('nama_menu');
            $table->string('ukuran', 10)->nullable()->after('kategori');
            $table->boolean('is_recommended')->default(false)->after('harga_jual');
        });
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn(['kategori', 'ukuran', 'is_recommended']);
        });
    }
};
