<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        Schema::create('attendances', function (Blueprint $table) {

            $table->id();

            // Relations
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('department_id');
            $table->unsignedBigInteger('shift_id');
            $table->unsignedBigInteger('shift_allocation_id')->nullable();

            // Attendance Date
            $table->date('attendance_date');

            // Status
            $table->enum('status', ['present', 'absent', 'leave', 'holiday'])
                  ->default('present');

            // Time tracking
            $table->time('check_in')->nullable();
            $table->time('check_out')->nullable();

            // Calculated fields
            $table->integer('late_minutes')->default(0);
            $table->integer('early_out_minutes')->default(0);
            $table->integer('overtime_minutes')->default(0);
            $table->integer('break_minutes')->default(0);

            // Admin / manual entry
            $table->boolean('is_manual')->default(false);
            $table->text('remarks')->nullable();

            // Audit
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();

            // Indexes
            $table->index(['attendance_date']);
            $table->index(['employee_id', 'attendance_date']);
            $table->index(['company_id']);
            $table->index(['department_id']);
            $table->index(['shift_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('attendances');
    }
};
