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
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->integer('employee_id')->nullable(); // References the employee this payroll record belongs to
            $table->double('gross_salary', 10, 2)->default('0'); // Total salary before deductions.
            $table->double('bonuses', 10, 2)->default('0'); // Any bonuses paid  in this pay period.
            $table->double('allowances', 10, 2)->default('0'); // Any allowances paid  in this pay period.
            $table->double('taxes_deduction', 10, 2)->default('0'); // Total tax deducted this period
            $table->double('other_deductions', 10, 2)->default('0')->nullable(); // Any other deductions made for this period (e.g. loans, advancess)
            $table->double('paid_amount', 10, 2)->default('0')->nullable();
            $table->double('salary_adavance', 10, 2)->default('0')->nullable();
            $table->date('pay_period_date')->nullable(); // The start date of the pay period
            $table->date('pay_period_end')->nullable(); // The end date of the pay period
            $table->date('pay_date')->nullable(); // The date on which the payment was made.
            $table->string('salary_month')->nullable();
            $table->string('payment_method')->nullable(); // The method used to pay the salary (e.g., bank transfer, check).
            $table->string('salary_due')->nullable();
            $table->string('due_salary')->nullable();
            $table->string('status')->nullable();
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
        Schema::dropIfExists('payrolls');
    }
};
