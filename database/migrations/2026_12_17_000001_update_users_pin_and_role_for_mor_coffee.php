<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql' || $driver === 'mariadb') {
            // Hapus unique index pada pin agar semua akun bisa memakai PIN default 112233
            $indexes = DB::select("SHOW INDEX FROM users WHERE Column_name = 'pin' AND Non_unique = 0");
            foreach ($indexes as $index) {
                DB::statement("ALTER TABLE users DROP INDEX `{$index->Key_name}`");
            }

            DB::statement("ALTER TABLE users MODIFY `pin` VARCHAR(60) NOT NULL DEFAULT '112233'");
            DB::statement("ALTER TABLE users MODIFY `role` ENUM('Owner', 'Manager', 'Shift Pagi', 'Shift Malam') NOT NULL");
        } else {
            Schema::table('users', function (Blueprint $table) {
                $table->string('pin', 60)->default('112233')->change();
                $table->string('role', 30)->change();
            });
        }
    }

    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql' || $driver === 'mariadb') {
            DB::statement("ALTER TABLE users MODIFY `pin` VARCHAR(4) NOT NULL");
            DB::statement("ALTER TABLE users MODIFY `role` ENUM('Owner', 'Shift Pagi', 'Shift Malam') NOT NULL");
        }
    }
};
