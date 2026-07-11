<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('blogs') && ! Schema::hasColumn('blogs', 'featured_image')) {
            Schema::table('blogs', function (Blueprint $table) {
                $table->string('featured_image')->nullable()->after('content');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('blogs') && Schema::hasColumn('blogs', 'featured_image')) {
            Schema::table('blogs', function (Blueprint $table) {
                $table->dropColumn('featured_image');
            });
        }
    }
};