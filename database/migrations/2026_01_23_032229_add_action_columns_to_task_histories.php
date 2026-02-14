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
        Schema::table('task_histories', function (Blueprint $table) {

            if (!Schema::hasColumn('task_histories', 'action')) {
                $table->string('action')->after('task_id');
            }

            if (!Schema::hasColumn('task_histories', 'remark')) {
                $table->string('remark')->nullable()->after('action');
            }

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('task_histories', function (Blueprint $table) {

            if (Schema::hasColumn('task_histories', 'remark')) {
                $table->dropColumn('remark');
            }

            if (Schema::hasColumn('task_histories', 'action')) {
                $table->dropColumn('action');
            }

        });
    }
};
