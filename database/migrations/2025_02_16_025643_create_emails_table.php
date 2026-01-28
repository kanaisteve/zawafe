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
        Schema::create('emails', function (Blueprint $table) {
            $table->id();
            $table->integer('type_id')->nullable();
            $table->integer('category_id')->nullable();
            $table->integer('sender_id')->nullable();
            $table->integer('receiver_id')->nullable();
            $table->integer('parent_email_id')->nullable();
            // $table->foreignId('receiver_id')->constrained('users')->onDelete('casade'); // Foreign key referencing the users table for the reciever.
            // $table->foreignId('parent_email_id')->nullable()->constrained('emails')->onDelete('casade'); // Points to the ID of the original mail for replies or threads.
            $table->text('receivers')->nullable();
            $table->string('subject')->nullable();
            $table->text('body')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('job_title')->nullable();
            $table->string('company')->nullable();
            $table->string('company_website')->nullable();
            $table->string('status')->nullable();
            $table->string('source')->nullable();
            $table->integer('user_id')->nullable();
            $table->integer('company_id')->nullable();
            $table->boolean('starred')->default(false);  // For marking emails as starred
            $table->boolean('bookmarked')->default(0);
            $table->boolean('is_read')->default(false); // Indicates whether the mail has been read by the receiver. Defaults to false
            $table->boolean('is_important')->default(false); // Marks the mail as important. Defaults to false
            $table->boolean('is_draft')->default(false); // Indicates if the mail is saved as draft. It stores unsent emails. Defaults to false.
            $table->json('attachments')->nullable(); // JSON array to store paths or metadata of attached files
            $table->timestamp('sent_at')->nullable(); // Nullable. The timestamp of when the mail was sent
            $table->date('date')->nullable();
            $table->softDeletes(); // Adds `deleted_at` column for soft deletes to allow restoring mails
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emails');
    }
};
