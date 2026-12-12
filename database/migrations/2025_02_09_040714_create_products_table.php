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
            $table->integer('user_id')->nullable();
            $table->integer('supplier_id');
            $table->integer('unit_id');
            $table->integer('product_category_id');
            $table->string('code')->nullable();
            $table->string('garage')->nullable();
            $table->string('store')->nullable();
            $table->string('name')->nullable();
            $table->text('image')->nullable();
            $table->decimal('quantity', 10, 2)->default(0);
            $table->integer('vat')->nullable();
            $table->decimal('vat_amount', 10, 2)->default(0);
            $table->double('unit_price', 10, 2)->nullable();
            $table->double('price_with_vat', 10, 2)->default('0');
            $table->double('total_price', 10, 2)->nullable();
            $table->double('buying_price', 10, 2)->default('0');
            $table->double('selling_price', 10, 2)->default('0');
            $table->integer('updated_by')->nullable();
            $table->string('buying_date')->nullable();
            $table->string('expire_date')->nullable();
            $table->string('status')->default('draft');
            $table->integer('company_id')->nullable();
            $table->integer('organization_id')->nullable();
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
