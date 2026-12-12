s<?php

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
        Schema::create('competitors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->foreignId('industry_id');
            $table->foreignId('company_type_id')->nullable();
            $table->integer('company_category_id')->nullable();
            $table->string('logo')->nullable();
            $table->string('name')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('mobile_number')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->string('twitter')->nullable();
            $table->string('facebook')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('instagram')->nullable();
            $table->string('industry')->nullable();
            $table->text('about')->nullable();
            $table->text('address')->nullable();
            $table->text('address_two')->nullable();
            $table->text('city')->nullable();
            $table->text('country')->nullable();
            $table->string('status')->default('draft');
            $table->integer('company_id')->nullable();
            $table->integer('organization_id')->nullable();
            $table->integer('country_id')->nullable();
            $table->integer('province_id')->nullable();
            $table->integer('district_id')->nullable();
            $table->integer('city_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('competitors');
    }
};
