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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            // if we delete the user should we also cascade and delete the user's project (usually: YES) 
            // $table->foreignId('user_id')->constrained()->cascadeOnDelete(); 
            $table->foreignId('user_id')->constrained()->onDelete('cascade')->nullable();
            $table->foreignId('category_id')->constrained('project_categories')->onDelete('cascade')->nullable();
            $table->string('title')->unique();
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->text('description')->nullable();
            $table->text('objective')->nullable();
            $table->integer('project_duration')->nullable();
            $table->string('status')->default('pending');
            $table->string('assignee')->nullable();
            $table->integer('team_lead')->nullable();
            $table->string('priority')->nullable();
            $table->string('technologies')->nullable();
            $table->string('client')->nullable();
            $table->string('purpose')->nullable();
            $table->string('assumptions')->nullable();
            $table->string('expected_benefits')->nullable();
            $table->string('resourses')->nullable();
            $table->string('success_criteria')->nullable();
            $table->string('dependencies')->nullable();
            $table->decimal('budget', 10, 2)->default(0);
            $table->string('url')->unique();
            $table->string('thumbnail')->nullable();
            $table->string('submitted_to')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('programme_id')->nullable();
            $table->integer('sub_programme_id')->nullable();
            $table->integer('type_id')->nullable();
            $table->integer('department_id')->nullable();
            $table->integer('company_id')->nullable();
            $table->integer('organization_id')->nullable();
            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();

            // $table->foreign('pcategory_id')
            //     ->references('id')
            //     ->on('pcategories')
            //     ->onDelete('cascade');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
