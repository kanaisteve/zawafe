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
        Schema::create('sub_programmes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('programme_id')->constrained()->cascadeOnDelete();
            $table->string('name')->nullable()->unique();
            $table->string('slug')->nullable()->unique();
            $table->string('description')->nullable();
            $table->string('problem')->nullable();
            $table->string('scope')->nullable();
            $table->string('duration')->nullable();
            $table->string('budget')->nullable();
            $table->string('assumptions')->nullable();
            $table->string('image')->nullable();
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
        Schema::dropIfExists('sub_programmes');
    }
};
