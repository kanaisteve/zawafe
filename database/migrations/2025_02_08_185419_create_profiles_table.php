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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->string('avatar')->nullable();
            $table->text('about')->nullable();
            $table->string('passport_no')->nullable();
            $table->string('drivers_license_no')->nullable();
            $table->text('nrc_front')->nullable();
            $table->text('nrc_back')->nullable();
            $table->string('payment_number')->nullable();
            $table->string('degree')->nullable();
            $table->string('company')->nullable();
            $table->string('occupation')->nullable();
            $table->string('religion')->nullable();
            $table->string('tribe')->nullable();
            $table->string('marital_status')->nullable();
            $table->integer('country_id')->nullable();
            $table->integer('province_id')->nullable();
            $table->integer('district_id')->nullable();
            $table->string('address')->nullable();
            $table->string('address_two')->nullable();
            $table->string('city')->nullable();
            $table->string('website')->nullable();
            $table->string('facebook')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('twitter')->nullable();
            $table->string('instagram')->nullable();
            $table->string('next_of_kin')->nullable();
            $table->string('next_of_kin_mobile_no')->nullable();
            $table->string('next_of_kin_mobile_no_2')->nullable();
            $table->string('next_of_kin_address')->nullable();
            $table->string('relationship_with_borrower')->nullable();
            $table->string('ethnic_grouping')->nullable(); // Black, Caucasian, Asian, other specify
            $table->string('co_worker')->nullable();
            $table->string('co_worker_mobile_no')->nullable();
            $table->integer('company_id')->nullable();
            $table->integer('business_id')->nullable();
            $table->integer('organization_id')->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
