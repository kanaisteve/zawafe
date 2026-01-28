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
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->foreignId('account_type_id');
            $table->integer('account_category_id')->nullable();
            $table->string('name')->nullable();
            $table->string('slug')->unique();
            $table->string('number')->unique();
            $table->decimal('balance', 10, 2)->default(0);
            $table->string('purpose')->nullable();
            $table->integer('company_id')->nullable();
            $table->integer('organization_id')->nullable();
            $table->string('status')->nullable();
            $table->string('vendor')->nullable();
            $table->string('vendor_number')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('income_percentage')->nullable();
            $table->date('date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
