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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_id')->nullable()->constrained()->cascadeOnDelete();
            $table->integer('type_to')->nullable();
            $table->integer('category_to')->nullable();
            $table->string('name')->nullable()->unique();
            $table->string('slug')->nullable()->unique();
            $table->string('description')->nullable();
            $table->string('status')->nullable(); // pending, in-progress, completed
            // $table->enum('status', ['pending', 'in-progress', 'completed']);
            $table->integer('assigned_to')->nullable();
            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();
            // $table->timestamp('due_date')->nullable();
            $table->string('priority')->nullable(); // low, medium, high
            // $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
            $table->string('impact')->nullable(); // low, medium, high
            $table->string('urgency')->nullable(); // urgent and important, important but not urgent, urgent but not important, not urgent not important
            $table->string('complexity')->nullable(); // simple, moderate or complex
            $table->string('location')->nullable(); // on-site, remote or client
            $table->integer('updated_by')->nullable();
            $table->integer('company_id')->nullable();
            $table->integer('organization_id')->nullable();
            $table->softDeletes();

            /**
             * Classifying Tasks By Urgency and Importance
             * ===========================================
             * 1. Urgent and Important: Tasks that require immediate attention (e.g., crisis resolution, fixing a system failure).
             * 2. Important but Not Urgent: Long-term goals that contribute to your objectives (e.g., system upgrades, strategic planning).
             * 3. Urgent but Not Important: Tasks that need quick action but don't contribute much to your goals (e.g., routine administrative tasks).
             * 4. Not Urgent and Not Important: Tasks that are neither urgent nor important, often distractions (e.g., unnecessary meetings).
             */
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
