<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('title');

            $table->enum('category', [
                'Task',
                'Meeting',
                'Calls',
                'Email'
            ]);

            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();

            $table->string('project')->nullable();

            $table->unsignedBigInteger('employee_id')->nullable();

            $table->enum('priority', [
                'High',
                'Medium',
                'Low'
            ])->default('Medium');

            $table->enum('status', [
                'Open',
                'Inprogress',
                'Completed',
                'Pending',
                'On-Hold'
            ])->default('Open');

            $table->text('description')->nullable();

            $table->string('attachment')->nullable();

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('employee_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
