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
        Schema::create('salary_advances', function (Blueprint $table) {
            $table->id();
            $table->integer('employee_id')->nullable(); // References the employee receiving the salary.
            $table->string('month');
            $table->string('year');
            $table->double('amount', 10, 2)->default('0'); // The amount of money advanced to the employee.
            $table->date('advance_date')->nullable(); // The date on which the salary advance is given.
            $table->string('reason')->nullable(); // The reason for the salary advance request.
            $table->integer('approved_by')->nullable(); // References the ID of the manager or HR personnel who approved the advance.
            $table->date('approval_date')->nullable(); // The date on which the salary advance was approved.
            $table->date('deduction_period_start')->nullable(); // The start date of the period during which the advance will be deducted from regular salaries.
            $table->date('deduction_period_end')->nullable(); // The end date of the period during which the advance will be deducted from regular salaries.
            $table->string('status')->nullable(); // The status of the advance (e.g., pending, approved, repaid).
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
        Schema::dropIfExists('salary_advances');
    }
};
