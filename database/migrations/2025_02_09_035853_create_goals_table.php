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
        Schema::create('goals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('goal_type_id')->constrained()->cascadeOnDelete();
            $table->string('name')->nullable();
            $table->string('description')->nullable(); // your why
            $table->string('slug')->nullable();
            $table->string('duration')->nullable(); // 12 Months
            $table->string('area_of_focus')->nullable(); // health, finance, relationships 
            $table->decimal('cost_estimate', 10, 2)->default(0);
            $table->decimal('amount_saved', 10, 2)->default(0);
            $table->decimal('amount_needed_monthly_to_reach_goal', 10, 2)->default(0);
            $table->string('status')->nullable(); // todo, in-progress, completed
            $table->string('priority')->nullable(); // low, medium, high
            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();
            $table->integer('current_amount')->nullable();
            $table->integer('target_amount')->nullable();
            $table->integer('quarter')->nullable();
            $table->integer('account_id')->nullable();
            $table->integer('account_number')->nullable();
            $table->boolean('is_archieved')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('department_id')->nullable();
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
        Schema::dropIfExists('goals');
    }
};
