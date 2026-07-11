<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roast_levels', function (Blueprint $table) {
            $table->id();
            $table->string('name');               // "Light", "Medium", "Medium-Dark", "Dark"
            $table->string('slug')->unique();     // "light", "medium", "medium-dark", "dark"
            $table->integer('level_order');       // urutan: 1=Light, 2=Medium, dst
            $table->text('description')->nullable(); // "Bright, acidic, fruity..."
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roast_levels');
    }
};