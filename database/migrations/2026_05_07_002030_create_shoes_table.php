<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('shoes', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('shoe_name', 50);
            $table->string('brand', 50);
            $table->string('category', 50);
            $table->string('size', 10);
            $table->string('color', 20);
            $table->integer('stock_quantity', 15);
            $table->decimal('price', 10, 2);
            $table->string('description', 255);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shoes');
    }
};
