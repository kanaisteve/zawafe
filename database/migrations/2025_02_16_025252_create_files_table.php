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
        Schema::create('files', function (Blueprint $table) {
            $table->id();
            $table->integer('document_id')->nullable();
            $table->integer('folder_id')->nullable();
            $table->string('folder')->nullable();  // For organizing records into folders
            $table->string('title')->nullable();
            $table->string('name')->nullable();
            $table->string('description')->nullable();
            $table->fullText(['title', 'description']); // Enable full-text search on these fields$table->string('document_type')->nullable(); // For categorizing documents
            $table->string('path')->nullable();
            $table->string('type')->nullable();
            $table->string('size')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('uploaded_by')->nullable();
            $table->integer('company_id')->nullable();
            $table->boolean('starred')->default(false);  // For marking records as starred
            $table->boolean('bookmarked')->default(0);
            $table->unsignedBigInteger('views')->default(0)->index();
            $table->unsignedBigInteger('downloads')->default(0)->index();
            $table->string('status')->default('pending');
            $table->json('shared_with')->nullable();
            $table->string('published_at')->nullable();
            $table->date('update_date')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('files');
    }
};
