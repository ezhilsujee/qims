<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id(); // Primary key

            $table->string('project_code')->unique(); 
            // Unique project identifier (e.g. PRJ-001)

            $table->string('name'); 
            // Project name

            $table->text('description')->nullable(); 
            // Project description

            $table->date('start_date')->nullable(); 
            // Project start date

            $table->date('end_date')->nullable(); 
            // Project end date

            $table->timestamps(); 
            // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
