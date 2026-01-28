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
        Schema::create('project_budget_transactions', function (Blueprint $table) {
            $table->id();
            $table->integer('project_id')->nullable();
            $table->integer('project_budget_id')->nullable();
            $table->date('date')->nullable();
            $table->string('repeat')->nullable();
            $table->string('description')->nullable();
            $table->string('slug')->unique()->nullable();
            $table->string('debit_account')->nullable();
            $table->string('credit_account')->nullable();
            $table->string('status')->default('draft');
            $table->integer('user_id')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('company_id')->nullable();
            $table->integer('organization_id')->nullable();
            $table->decimal('quantity',)->default(0);
            $table->decimal('amount', 10, 2)->default(0);
            $table->decimal('balance', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_budget_transactions');
    }
};
