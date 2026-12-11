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
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->increments('movement_id');
            $table->unsignedInteger('inventory_id');
            $table->unsignedInteger('user_id');
            $table->string('movement_type');
            $table->integer('qty_change');
            $table->string('reference_no');
            $table->timestamp('timestamp');
            $table->timestamps();
            $table->foreign('inventory_id')->references('inventory_id')->on('inventories');
            $table->foreign('user_id')->references('user_id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
