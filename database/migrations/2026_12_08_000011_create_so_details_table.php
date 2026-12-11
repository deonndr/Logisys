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
        Schema::create('so_details', function (Blueprint $table) {
            $table->increments('so_detail_id');
            $table->unsignedInteger('so_id');
            $table->unsignedInteger('product_id');
            $table->integer('qty_ordered');
            $table->integer('qty_picked')->default(0);
            $table->timestamps();
            $table->foreign('so_id')->references('so_id')->on('sales_orders');
            $table->foreign('product_id')->references('product_id')->on('products');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('so_details');
    }
};
