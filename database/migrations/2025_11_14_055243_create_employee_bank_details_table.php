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
        Schema::create('employee_bank_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade'); // foreign key to the employees table
            $table->string('bank_name');
            $table->string('bank_account');
            $table->string('ifsc_code');
            $table->decimal('levy_rate', 8, 2); // Precision of 8 digits, 2 decimal places
            $table->date('levy_start_date');
            $table->date('levy_end_date');
            $table->date('levy_revised_date')->nullable();
            $table->string('branch_address');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_bank_details');
    }
};
