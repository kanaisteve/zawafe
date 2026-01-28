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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->integer('company_id')->nullable();
            $table->integer('document_type_id')->nullable();
            $table->integer('document_category_id')->nullable();
            $table->integer('folder_id')->nullable();
            $table->string('title')->nullable();
            $table->string('sub_title')->nullable();
            $table->string('description')->nullable();
            $table->fullText(['title', 'description']); // Enable full-text search on these fields$table->string('document_type')->nullable(); // For categorizing documents
            $table->string('shelf_reference')->nullable();
            $table->text('abstract')->nullable();
            $table->string('edition')->nullable();
            $table->string('cover_photo')->nullable();
            $table->string('filename')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_type')->nullable();
            $table->string('file_size')->nullable();
            $table->integer('uploaded_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->boolean('starred')->default(false);  // For marking records as starred
            $table->boolean('bookmarked')->default(0);
            $table->unsignedBigInteger('views')->default(0)->index();
            $table->unsignedBigInteger('downloads')->default(0)->index();
            $table->json('shared_with')->nullable();
            $table->string('status')->default('pending');
            $table->date('published_at')->nullable();
            $table->date('update_date')->nullable();
            // $table->foreignId('uploaded_by')->nullable()->constrained('companies')->onDelete('cascade');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
