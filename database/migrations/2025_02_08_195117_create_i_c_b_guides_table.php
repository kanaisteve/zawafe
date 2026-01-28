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
        Schema::create('i_c_b_guides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->integer('industry_code')->nullable();
            $table->string('industry')->nullable();
            $table->integer('supersector_code')->nullable();
            $table->string('supersector')->nullable();
            $table->integer('sector_code')->nullable();
            $table->string('sector')->nullable();
            $table->integer('sub_sector_code')->nullable();
            $table->string('sub_sector')->nullable();
            $table->string('slug')->unique()->nullable();
            $table->string('definition')->nullable();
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
        Schema::dropIfExists('i_c_b_guides');
    }
};
