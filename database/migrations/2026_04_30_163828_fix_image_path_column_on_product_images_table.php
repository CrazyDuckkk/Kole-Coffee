<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('product_images', 'file_path') && ! Schema::hasColumn('product_images', 'image_path')) {
            Schema::table('product_images', function (Blueprint $table) {
                $table->renameColumn('file_path', 'image_path');
            });

            return;
        }

        if (! Schema::hasColumn('product_images', 'image_path')) {
            Schema::table('product_images', function (Blueprint $table) {
                $table->string('image_path')->after('product_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('product_images', 'image_path') && ! Schema::hasColumn('product_images', 'file_path')) {
            Schema::table('product_images', function (Blueprint $table) {
                $table->renameColumn('image_path', 'file_path');
            });
        }
    }
};