<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sub_projects', function (Blueprint $table) {
            $table->id(); // Primary key

            $table->foreignId('project_id')
                  ->constrained('projects')
                  ->cascadeOnDelete();
            // Each sub-project belongs to one project

            $table->string('sub_project_code')->unique(); 
            // Unique sub-project identifier (e.g. SUB-API-01)

            $table->string('name'); 
            // Sub-project name

            $table->text('description')->nullable(); 
            // Sub-project description

            $table->date('start_date')->nullable(); 
            // Sub-project start date

            $table->date('end_date')->nullable(); 
            // Sub-project end date

            $table->timestamps(); 
            // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sub_projects');
    }
};
