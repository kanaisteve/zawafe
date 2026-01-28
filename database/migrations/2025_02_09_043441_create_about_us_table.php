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
        Schema::create('about_us', function (Blueprint $table) {
            $table->id();
            $table->string('title_1')->nullable();
            $table->text('about_img')->nullable();
            $table->text('about_content')->nullable();
            $table->string('title_2')->nullable();
            $table->text('what_we_do_img')->nullable();
            $table->text('what_we_do_content')->nullable();
            $table->string('title_3')->nullable();
            $table->text('vision_img')->nullable();
            $table->text('vision_content')->nullable();
            $table->string('title_4')->nullable();
            $table->text('mission_img')->nullable();
            $table->text('mission_content')->nullable();
            $table->string('title_5')->nullable();
            $table->text('values_img')->nullable();
            $table->text('values_content')->nullable();
            $table->string('title_6')->nullable();
            $table->text('client_img')->nullable();
            $table->text('client_content')->nullable();
            $table->string('title_7')->nullable();
            $table->string('intro_img')->nullable();
            $table->string('intro_content')->nullable();
            $table->string('happy_clients_count')->nullable();
            $table->string('projects_count')->nullable();
            $table->string('hour_of_support_count')->nullable();
            $table->string('hard_workers_count')->nullable();
            $table->integer('user_id')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('company_id')->nullable();
            $table->integer('organization_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_us');
    }
};
