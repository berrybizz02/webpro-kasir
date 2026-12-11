<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE `user` MODIFY `role` ENUM('0','1','2') NOT NULL DEFAULT '0'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `user` MODIFY `role` ENUM('0','1') NOT NULL DEFAULT '0'");
    }
};