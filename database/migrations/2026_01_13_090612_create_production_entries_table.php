<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        Schema::create('production_entries', function (Blueprint $table) {
            $table->id();

            $table->date('production_date');

            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('project_id');
            $table->unsignedBigInteger('sub_project_id');

            $table->decimal('production_hours', 5, 2)->default(0);
            $table->text('remarks')->nullable();

            $table->timestamps();

            // Foreign Keys (Simple)
            $table->foreign('employee_id')->references('id')->on('employees');
            $table->foreign('project_id')->references('id')->on('projects');
            $table->foreign('sub_project_id')->references('id')->on('sub_projects');
        });
    }

    public function down()
    {
        Schema::dropIfExists('production_entries');
    }
};
