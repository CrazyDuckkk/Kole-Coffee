<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE products MODIFY stock DECIMAL(10,2) UNSIGNED NOT NULL DEFAULT 0.00');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE products MODIFY stock INT UNSIGNED NOT NULL DEFAULT 0');
    }
};