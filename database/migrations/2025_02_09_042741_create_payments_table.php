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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('invoice_id')->nullable();
            $table->integer('transaction_id')->nullable();
            $table->integer('customer_id')->nullable();
            $table->string('account')->nullable();
            $table->string('method')->nullable();
            $table->string('gateway')->nullable();
            $table->string('currency')->nullable();
            $table->string('plan')->nullable();
            $table->string('reference')->nullable();
            $table->string('token')->unique();
            $table->double('paid_amount',)->nullable();
            $table->double('due_amount',)->nullable();
            $table->double('discount_amount',)->nullable();
            $table->double('total_amount',)->nullable();
            $table->decimal('amount', 10, 2)->nullable();
            $table->string('status')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
