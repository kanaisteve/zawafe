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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->integer('asset_type_id')->nullable();
            $table->integer('asset_category_id')->nullable();
            $table->string('code')->nullable();
            $table->integer('brand_id')->nullable();
            $table->integer('assigned_to')->nullable();
            $table->string('assignee')->nullable();
            $table->string('name')->nullable();
            $table->string('slug')->nullable();
            $table->string('type')->nullable();
            $table->string('brand')->nullable();
            $table->string('category')->nullable();
            $table->string('department')->nullable();
            $table->string('model')->nullable();
            $table->string('serial_number')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->integer('user_id')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('company_id')->nullable();
            $table->integer('organization_id')->nullable();
            $table->date('date_of_installation')->nullable();
            $table->date('date_of_purchase')->nullable();
            $table->date('date_of_disposal')->nullable();
            $table->string('purchased_from')->nullable();
            $table->date('date')->nullable();
            $table->string('notes')->nullable();
            $table->string('status')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
