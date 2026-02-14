<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {

            // Who created the task: admin or employee
            $table->enum('created_by', ['admin', 'employee'])
                  ->default('admin')
                  ->after('employee_id');

            // ID of admin or employee who created the task
            $table->unsignedBigInteger('created_by_id')
                  ->nullable()
                  ->after('created_by');
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['created_by', 'created_by_id']);
        });
    }
};
