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
        Schema::create('technologies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->integer('technology_type_id')->nullable();
            $table->integer('technology_category_id')->nullable();
            $table->string('name')->nullable();
            $table->string('slug')->unique();
            $table->text('excerpt')->unique();
            $table->text('description')->unique();
            $table->string('image')->nullable();
            $table->string('status')->default('draft');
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
        Schema::dropIfExists('technologies');
    }
};
