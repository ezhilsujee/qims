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
        Schema::create('course_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');

        $table->string('bcss_start')->nullable();

        $table->string('csoc_start')->nullable();
        $table->string('csoc_expiry')->nullable();

        $table->string('coretrade_start')->nullable();
        $table->string('coretrade_expiry')->nullable();

        $table->string('wah_start')->nullable();   // Work at Height
        $table->string('wah_expiry')->nullable();

        $table->string('scissor_start')->nullable();
        $table->string('scissor_expiry')->nullable();

        $table->string('rigger_start')->nullable();
        $table->string('rigger_expiry')->nullable();

        $table->string('other_course_name')->nullable();
        $table->string('other_start')->nullable();
        $table->string('other_expiry')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_details');
    }
};
