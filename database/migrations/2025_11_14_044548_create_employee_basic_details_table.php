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
        Schema::create('employee_basic_details', function (Blueprint $table) {
            $table->id();
             $table->unsignedBigInteger('employee_id')->unique();  // Link to employees table

        $table->string('phone')->nullable();
        $table->string('gender')->nullable();
        $table->date('dob')->nullable();
        $table->string('blood_group')->nullable();
        $table->string('nationality')->nullable();
        $table->string('other_nationality')->nullable();
        $table->string('religion')->nullable();
        $table->string('marital_status')->nullable();
        $table->text('address')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_basic_details');
    }
};
