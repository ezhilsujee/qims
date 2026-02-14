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
        Schema::create('experience_details', function (Blueprint $table) {
            $table->id();
             $table->unsignedBigInteger('employee_id');

        // Company Information (Singapore Optional)
        $table->string('previous_company_name')->nullable();
        $table->string('designation')->nullable();
        $table->date('start_date')->nullable();
        $table->date('end_date')->nullable();
        $table->string('job_position')->nullable();
        $table->string('salary')->nullable();
        $table->string('reason_for_leaving')->nullable();
        $table->boolean('present_working')->default(0);

        // Summary Fields
        $table->string('construction_company_name')->nullable();
        $table->integer('construction_years')->nullable();
        $table->integer('construction_months')->nullable();

        $table->string('marine_company_name')->nullable();
        $table->integer('marine_years')->nullable();
        $table->integer('marine_months')->nullable();

        $table->string('other_company_name')->nullable();
        $table->integer('other_years')->nullable();
        $table->integer('other_months')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('experience_details');
    }
};
