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
        Schema::create('challan_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('challan_id')->constrained()->onDelete('cascade');
            $table->string('batch_no');
            $table->string('quality_no');
            $table->decimal('gross_qty', 10, 2)->default(0);
            $table->decimal('w_flg_q', 10, 2)->default(0);
            $table->decimal('r_flg_q', 10, 2)->default(0);
            $table->decimal('meter', 10, 2)->default(0);
            $table->decimal('rate', 10, 2)->default(0);
            $table->decimal('mrp', 10, 2)->default(0);
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('challan_items');
    }
};
