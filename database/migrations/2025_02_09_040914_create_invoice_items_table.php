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
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->date('date')->nullable();
            $table->integer('invoice_id')->nullable();
            $table->integer('category_id')->nullable();
            $table->integer('product_id')->nullable();
            $table->decimal('qty', 10, 2)->default(0);
            $table->decimal('vat', 10, 2)->default(0);
            $table->double('unit_price', 10, 2)->nullable();
            $table->double('price_with_vat', 10, 2)->nullable();
            $table->double('total_price', 10, 2)->nullable();
            $table->string('status')->nullable();
            // $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
    }
};
