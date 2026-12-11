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
        Schema::create('stock_adjustments', function (Blueprint $table) {
            $table->increments('adjustment_id');
            $table->unsignedInteger('inventory_id');
            $table->unsignedInteger('requested_by');
            $table->unsignedInteger('approved_by')->nullable();
            $table->integer('qty_diff');
            $table->string('reason');
            $table->enum('status', ['Pending', 'Approved', 'Rejected']);
            $table->timestamps();
            $table->foreign('inventory_id')->references('inventory_id')->on('inventories');
            $table->foreign('requested_by')->references('user_id')->on('users');
            $table->foreign('approved_by')->references('user_id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_adjustments');
    }
};
