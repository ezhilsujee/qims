<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendance', function (Blueprint $table) {
            // Make shift_allocation_id nullable
            $table->foreignId('shift_allocation_id')
                  ->nullable()
                  ->change();
        });
    }

    public function down(): void
    {
        Schema::table('attendance', function (Blueprint $table) {
            // Revert back to not nullable
            $table->foreignId('shift_allocation_id')
                  ->nullable(false)
                  ->change();
        });
    }
};
