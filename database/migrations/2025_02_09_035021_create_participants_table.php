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
        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // $table->foreignId('participant_type_id')->constrained('forum_fees')->onDelete('cascade');
            $table->foreignId('event_id')->nullable()->constrained('events')->onDelete('set null');
            $table->foreignId('event_fee_id')->nullable()->constrained('event_fees')->onDelete('set null');
            $table->foreignId('exhibitor_fee_id')->nullable()->constrained('exhibitor_fees')->onDelete('set null');
            $table->foreignId('session_fee_id')->nullable()->constrained('session_fees')->onDelete('set null');
            $table->foreignId('sponsorship_package_id')->nullable()->constrained('sponsorship_packages')->onDelete('set null');
            $table->string('payment_method');
            $table->string('proof_of_payment')->nullable();
            $table->string('student_id')->nullable();
            $table->string('student_id_back')->nullable();
            $table->json('field_trips')->nullable();
            $table->string('field_trip_fees')->nullable();
            $table->boolean('paid')->default(0);
            // $table->boolean('paid')->default(false);
            $table->string('payment_status')->default('pending'); // pending, completed
            $table->boolean('terms_agreed')->default(0);
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->decimal('balance', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};
