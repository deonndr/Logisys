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
        Schema::create('po_details', function (Blueprint $table) {
            $table->increments('po_detail_id');
            $table->unsignedInteger('po_id');
            $table->unsignedInteger('product_id');
            $table->integer('qty_ordered');
            $table->integer('qty_received')->default(0);
            $table->timestamps();
            $table->foreign('po_id')->references('po_id')->on('purchase_orders');
            $table->foreign('product_id')->references('product_id')->on('products');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('po_details');
    }
};
