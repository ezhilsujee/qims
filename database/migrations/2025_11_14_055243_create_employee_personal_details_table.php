<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeePersonalDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employee_personal_details', function (Blueprint $table) {
            $table->id(); // auto-incrementing primary key
            $table->foreignId('employee_id')->constrained('employees'); // Assuming there's an employees table

            // Required fields
            $table->string('passport_no'); // Passport Number
            $table->date('passport_issue_date'); // Passport Issue Date
            $table->date('passport_expiry_date'); // Passport Expiry Date
            $table->string('hand_phone'); // Hand Phone number (Home town)

            // Optional fields
            $table->string('permit_type')->nullable(); // Pass/Permit Type
            $table->string('nric_no')->nullable(); // NRIC Number (nullable for non-local staff)
            $table->string('wp_no')->nullable(); // Work Permit Number
            $table->string('fin_no')->nullable(); // FIN Number
            $table->date('application_date')->nullable(); // Application Date
            $table->date('permit_start_date')->nullable(); // Permit Start Date
            $table->date('permit_end_date')->nullable(); // Permit End Date
            $table->date('permit_renewal_date')->nullable(); // Permit Renewal Date
            $table->timestamps(); // Laravel automatically manages created_at and updated_at columns
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('employee_personal_details');
    }
}
