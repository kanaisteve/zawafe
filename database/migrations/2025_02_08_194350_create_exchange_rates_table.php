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
        Schema::create('exchange_rates', function (Blueprint $table) {
            $table->id();
            $table->integer('currency_id')->nullable();
            $table->string('base_currency')->unique();
            $table->string('quote_currency')->unique();
            $table->decimal('rate', 10, 2)->default(0);
            $table->decimal('price', 10, 2)->default(0);
            $table->string('status')->nullable();
            $table->date('rate_date')->unique();
            $table->integer('user_id')->nullable();
            $table->integer('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exchange_rates');
    }
};
