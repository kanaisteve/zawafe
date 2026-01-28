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
        Schema::create('expense_sub_catgories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expense_category_id');
            $table->string('name')->nullable();
            $table->string('icon')->nullable();
            $table->string('type')->nullable(); // fixed or variable
            $table->string('description')->nullable();
            $table->string('slug')->unique();
            $table->string('class')->nullable(); 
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
        Schema::dropIfExists('expense_sub_catgories');
    }
};
