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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->nullable();
            $table->integer('venue_id')->nullable();
            $table->integer('event_type_id')->nullable();
            $table->integer('event_category_id')->nullable();
            $table->integer('organizer_id')->nullable();
            $table->string('title')->nullable(); // Event name
            $table->string('theme')->nullable(); // Event theme
            $table->string('slug')->unique();
            $table->string('venue')->nullable(); // Event venue
            $table->text('map')->nullable();
            $table->text('image')->nullable();
            $table->string('speakers')->nullable();
            $table->text('description')->nullable(); // Optional event description
            $table->text('directions')->nullable(); // Optional event directions
            $table->decimal('price', 10, 2)->nullable();
            // $table->decimal('price', 10, 2)->default(0);
            $table->datetime('start_date')->nullable(); // When the event starts
            $table->datetime('end_date')->nullable(); // Optional end date
            $table->datetime('fieldtrip_start_date')->nullable(); // When the Field Trip starts
            $table->datetime('fieldtrip_end_date')->nullable(); // When the Field Trip ends
            $table->datetime('deadline')->nullable(); // When event registraion ends
            $table->text('inquiries')->nullable(); // For any inquiries, please contact ...
            $table->string('status')->default('pending');
            $table->string('protective_equipment')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('company_id')->nullable();
            $table->integer('organization_id')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
