<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Species belum punya is_active
        Schema::table('species', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('description');
        });

        // RoastLevel belum punya is_active
        Schema::table('roast_levels', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('species', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
        Schema::table('roast_levels', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
};