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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('batch_no')->nullable();
            $table->string('quality_no')->nullable();
            $table->string('shade')->nullable();
            $table->decimal('mrp', 10, 2)->nullable();
            $table->decimal('meter', 10, 2)->nullable();
            $table->string('flag')->nullable();
            $table->decimal('rate', 10, 2)->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
