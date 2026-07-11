<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_forms', function (Blueprint $table) {
            $table->id();
            $table->string('name');               // "Green Beans" / "Roasted Beans"
            $table->string('slug')->unique();     // "green-beans" / "roasted-beans"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_forms');
    }
};