<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('origins', function (Blueprint $table) {
            $table->id();
            $table->string('name');               // "Gayo, Aceh"
            $table->string('slug')->unique();     // "gayo-aceh"
            $table->string('region')->nullable(); // "Sumatera"
            $table->string('altitude')->nullable(); // "1.200 - 1.600 mdpl"
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('origins');
    }
};