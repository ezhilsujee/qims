<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            // Drop old foreign key (users)
            $table->dropForeign(['employee_id']);

            // Ensure column is nullable if using SET NULL
            $table->unsignedBigInteger('employee_id')->nullable()->change();

            // Add new foreign key (employees)
            $table->foreign('employee_id')
                ->references('id')
                ->on('employees')
                ->nullOnDelete(); // ON DELETE SET NULL
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            // Drop employees FK
            $table->dropForeign(['employee_id']);

            // Restore users FK
            $table->foreign('employee_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }
};
