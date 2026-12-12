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
        Schema::create('strategic_plans', function (Blueprint $table) {
            $table->id();
            $table->string('period')->nullable();
            // $table->string('slug')->unique();
            // $table->string('image')->nullable();
            $table->string('mandate')->nullable();
            $table->string('vision')->nullable();
            $table->text('mission')->nullable();
            $table->text('commitment')->nullable();
            $table->string('executive_summary_photo')->nullable();
            $table->text('executive_summary')->nullable();
            $table->string('forward_photo')->nullable();
            $table->text('forward')->nullable();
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
        Schema::dropIfExists('strategic_plans');
    }
};
