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
        Schema::create('event_registrations', function (Blueprint $table) {
            $table->id();
            $table->integer('event_id')->nullable();
            $table->string('title')->nullable();
            $table->string('name')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('gender')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('telephone')->nullable();
            $table->string('photo')->nullable();
            $table->string('place_of_birth')->nullable();
            $table->string('nrc_number')->nullable()->nullable();
            $table->text('nrc_front')->nullable();
            $table->text('nrc_back')->nullable();
            $table->date('dob')->nullable();
            $table->integer('age')->nullable();
            $table->string('address')->nullable();
            $table->string('address_two')->nullable();
            $table->string('town')->nullable();
            $table->string('street')->nullable();
            $table->string('area')->nullable();
            $table->string('province')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->nullable();
            $table->string('company')->nullable();
            $table->string('organization')->nullable();
            $table->string('job_title')->nullable();
            $table->string('website')->nullable();
            $table->string('facebook')->nullable();
            $table->string('twitter')->nullable();
            $table->string('instagram')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('github')->nullable();
            $table->string('skype')->nullable();
            $table->text('about')->nullable();
            $table->string('role')->nullable();
            $table->string('type')->nullable();
            $table->string('hear_about_us')->nullable();
            $table->string('attend_field_trip')->nullable();
            $table->string('protective_equipment')->nullable();
            $table->boolean('paid')->default(false);
            $table->string('payment_status')->default('pending'); // pending, completed
            $table->boolean('terms_agreed')->default(0);
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->decimal('balance', 10, 2)->default(0);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_registrations');
    }
};
