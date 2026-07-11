<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('testimonials')) {
            DB::statement('ALTER TABLE testimonials MODIFY rating TINYINT UNSIGNED NULL');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('testimonials')) {
            DB::statement('ALTER TABLE testimonials MODIFY rating TINYINT UNSIGNED NOT NULL DEFAULT 5');
        }
    }
};