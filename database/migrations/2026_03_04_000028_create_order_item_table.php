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
        Schema::create('order_item', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_order');
            $table->unsignedBigInteger('id_product');
            $table->string('name');
            $table->string('description');
            $table->decimal('unit_value', 10, 2);
            $table->decimal('amount_value', 10, 2);
            $table->integer('quantity');
            $table->string('observation');
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('id_order')->references('id')->on('order');
            $table->foreign('id_product')->references('id')->on('product');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_item');
    }
};
