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
        Schema::create('employee_salaries', function (Blueprint $table) {
            $table->id();
             $table->foreignId('employee_id')->constrained()->onDelete('cascade');
        $table->string('basic_salary_month')->nullable();
        $table->string('basic_salary_day')->nullable();
        $table->string('ot_1_70')->nullable();
        $table->string('ot_71_80')->nullable();
        $table->string('ot_81_up')->nullable();
        $table->string('sunday_hour')->nullable();
        $table->string('sunday_allowance')->nullable();
        $table->string('transport_allowance')->nullable();
        $table->string('food_allowance')->nullable();
        $table->string('punctual_allowance')->nullable();
        $table->string('accommodation_allowance')->nullable();
        $table->date('accommodation_start')->nullable();
        $table->date('accommodation_end')->nullable();
        $table->string('other_allowance')->nullable();
        $table->string('deduction')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_salaries');
    }
};
