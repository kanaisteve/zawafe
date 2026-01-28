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
        Schema::create('debts', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->nullable();
            $table->integer('debt_category_id')->nullable();
            $table->integer('debt_type_id')->nullable();
            $table->date('date')->nullable();
            $table->string('lender')->nullable();
            $table->string('description')->nullable();
            $table->integer('rate')->nullable();
            $table->decimal('amount', 10, 2)->default(0);
            $table->decimal('interest', 10, 2)->default(0);
            $table->decimal('fee', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            $table->decimal('balance', 10, 2)->default(0);
            $table->integer('duration')->nullable();
            $table->integer('updated_by')->nullable();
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
        Schema::dropIfExists('debts');
    }
};
