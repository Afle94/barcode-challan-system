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
        Schema::table('products', function (Blueprint $table) {

        // Add new columns
        $table->decimal('w_flg_q', 10, 2)->default(0)->after('mrp');
        $table->decimal('r_flg_q', 10, 2)->default(0)->after('w_flg_q');

        // Remove old flag column
        $table->dropColumn('flag');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {

        $table->dropColumn(['w_flg_q', 'r_flg_q']);

        $table->string('flag')->nullable();
    });
    }
};
