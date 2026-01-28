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
        Schema::create('g_i_c_s', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->integer('sector_code')->nullable();
            $table->string('sector')->nullable();
            $table->integer('industry_group_code')->nullable();
            $table->string('industry_group')->nullable();
            $table->integer('industry_code')->nullable();
            $table->string('industry')->nullable();
            $table->integer('sub_industry_code')->nullable();
            $table->string('sub_industry')->nullable();
            $table->string('description')->nullable();
            $table->string('slug')->unique()->nullable();
            $table->string('status')->default('draft');
            $table->integer('created_by')->nullable();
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
        Schema::dropIfExists('g_i_c_s');
    }
};
