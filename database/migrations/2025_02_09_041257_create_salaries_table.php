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
        Schema::create('salaries', function (Blueprint $table) {
            $table->id(); // Unique identifier for each salary record.
            $table->integer('employee_id')->nullable(); // References the employee receiving the salary
            $table->double('amount')->default('0'); // The gross salary amount paid to the employee.
            $table->double('bonus')->default('0'); // Any regular bonueses the employee receives
            $table->double('allowances')->default('0'); // Any regular allowances (e.g. housing, transportation)
            $table->double('taxes_deducted')->default('0'); // The amount of taxes deducted from the gross salary.
            $table->double('deductions')->default('0'); // Any regular deductions (e.g. napsa, nhima and insurance)
            $table->double('net_amount')->default('0'); // The net amount paid to the employee after deductions.
            $table->date('pay_date')->nullable(); // The date on which the salary is paid.
            $table->date('effective_date')->nullable(); // The date from which this salary structure is effective
            $table->date('expiration_date')->nullable(); // The date until which this salary structure is valid.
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
        Schema::dropIfExists('salaries');
    }
};
