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
        Schema::create('key_activities', function (Blueprint $table) {
            $table->id();
            $table->integer('priority_action_id')->nullable();
            $table->integer('key_output_id')->nullable();
            $table->integer('strategy_goal_id')->nullable();
            $table->string('title')->nullable();
            $table->string('source')->nullable();
            $table->string('measure_of_verification')->nullable();
            $table->string('key_performance_indicators')->nullable();
            $table->string('assumption')->nullable();
            $table->string('driver')->nullable();
            $table->string('budget_1')->nullable();
            $table->string('budget_2')->nullable();
            $table->string('budget_3')->nullable();
            $table->string('budget_4')->nullable();
            $table->string('budget_5')->nullable();
            $table->string('total_budget')->nullable();
            $table->string('duration')->nullable();
            $table->string('status')->default('draft');
            $table->integer('user_id')->nullable();
            $table->integer('updated_by')->nullable();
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
        Schema::dropIfExists('key_activities');
    }
};
