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
        Schema::create('goal_action_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->integer('goal_id')->nullable();
            $table->integer('sub_goal_id')->nullable();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('resources')->nullable();
            $table->text('challenges')->nullable();
            $table->decimal('cost', 10, 2)->default(0);
            $table->decimal('target_amount', 10, 2)->default(0);
            $table->decimal('current_amount', 10, 2)->default(0);
            $table->string('status')->nullable(); // todo, in-progress, completed
            $table->string('priority')->nullable(); // low, medium, high
            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();
            $table->integer('assigned_to')->nullable();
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
        Schema::dropIfExists('goal_action_plans');
    }
};
