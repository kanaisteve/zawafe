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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->integer('number')->nullable();
            $table->integer('customer_id')->nullable();
            $table->string('name')->nullable();
            $table->string('type')->nullable();
            $table->integer('expense_category_id')->nullable();
            $table->string('description')->nullable();
            $table->integer('debit_account')->nullable();
            $table->integer('credit_account')->nullable();
            $table->decimal('debit_amount', 10, 2)->default(0);
            $table->decimal('credit_amount', 10, 2)->default(0);
            $table->decimal('quantity',)->default(0);
            $table->decimal('amount', 10, 2)->default(0);
            $table->decimal('vat_amount', 10, 2)->nullable();
            $table->decimal('balance', 10, 2)->default(0);
            $table->string('paid_with')->nullable();
            $table->string('doc_no')->nullable();
            $table->string('link')->nullable();
            $table->string('repeat')->nullable();
            $table->string('status')->default('pending');
            $table->integer('user_id')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('company_id')->nullable();
            $table->integer('organization_id')->nullable();
            $table->date('date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
