<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('task_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained('tasks')->onDelete('cascade');

            // Track all editable fields
            $table->string('title');
            $table->foreignId('employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->string('category');
            $table->date('start_date');
            $table->date('due_date');
            $table->string('priority');
            $table->string('status');
            $table->text('description')->nullable();

            // Track who performed the update
            $table->string('performed_by');  // admin / employee
            $table->foreignId('performed_by_id'); // user id

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_histories');
    }
};
