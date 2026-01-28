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
        Schema::create('exit_interviews', function (Blueprint $table) {
            $table->id();
            $table->integer('interview_id')->nullable(); // name of interviewer
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->text('feedback')->nullable(); // feedback and comment from the employee
            $table->date('interview_date')->nullable(); // date when the exit interview was conducted
            $table->integer('user_id')->nullable();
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
        Schema::dropIfExists('exit_interviews');
    }
};
