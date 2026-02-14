<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {

            /*
            |-----------------------------------------
            | Client Reference (SAFE)
            |-----------------------------------------
            */
            $table->unsignedBigInteger('client_id')
                  ->nullable()
                  ->after('project_code');

            $table->foreign('client_id')
                  ->references('id')
                  ->on('clients')
                  ->nullOnDelete(); // SAFE for existing rows

            /*
            |-----------------------------------------
            | Work Order Details
            |-----------------------------------------
            */
            $table->string('work_order_no', 100)
                  ->nullable()
                  ->after('client_id');

            $table->date('work_order_date')
                  ->nullable()
                  ->after('work_order_no');

            /*
            |-----------------------------------------
            | Representative (Employee – Manager)
            |-----------------------------------------
            */
            $table->unsignedBigInteger('representative_id')
                  ->nullable()
                  ->after('work_order_date');

            $table->foreign('representative_id')
                  ->references('id')
                  ->on('employees')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {

            $table->dropForeign(['client_id']);
            $table->dropForeign(['representative_id']);

            $table->dropColumn([
                'client_id',
                'work_order_no',
                'work_order_date',
                'representative_id',
            ]);
        });
    }
};
