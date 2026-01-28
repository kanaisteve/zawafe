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
        Schema::create('challenges', function (Blueprint $table) {
            $table->id();
            $table->string('strategic_plan_id')->nullable();
            $table->string('category')->nullable();
            $table->string('type')->nullable();
            $table->string('title')->nullable();
            $table->string('name')->nullable();
            // $table->string('slug')->unique()->nullable();
            $table->text('mitigation_strategies')->nullable();
            $table->string('image')->nullable();
            $table->string('impact')->nullable();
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
        Schema::dropIfExists('challenges');
    }
};
