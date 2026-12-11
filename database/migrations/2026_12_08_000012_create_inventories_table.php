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
        Schema::create('inventories', function (Blueprint $table) {
            $table->increments('inventory_id');
            $table->unsignedInteger('product_id');
            $table->unsignedInteger('location_id');
            $table->string('lot_number')->nullable();
            $table->date('expiry_date')->nullable();
            $table->integer('qty');
            $table->enum('status', ['Good', 'Quarantine']);
            $table->timestamps();
            $table->foreign('product_id')->references('product_id')->on('products');
            $table->foreign('location_id')->references('location_id')->on('locations');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
