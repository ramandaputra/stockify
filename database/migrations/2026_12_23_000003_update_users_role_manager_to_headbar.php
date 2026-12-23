<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` VARCHAR(50) NOT NULL DEFAULT 'Shift Pagi'");

        DB::table('users')
            ->where('role', 'Manager')
            ->update([
                'role' => 'Headbar',
                'name' => 'Headbar Satu.rasi',
            ]);
    }

    public function down(): void
    {
        DB::table('users')
            ->where('role', 'Headbar')
            ->update([
                'role' => 'Manager',
                'name' => 'Manager Satu.rasi',
            ]);
    }
};
