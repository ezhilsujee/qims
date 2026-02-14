<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();

            $table->string('shift_name');

            $table->integer('total_hours')->nullable();
            $table->integer('mandatory_hours');

            $table->time('in_time');
            $table->time('out_time');

            $table->integer('normal_hours')->default(8);
            $table->integer('ot_hours')->nullable();

            // Break in HOURS (same format as normal hours)
            $table->integer('break_hours')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};
