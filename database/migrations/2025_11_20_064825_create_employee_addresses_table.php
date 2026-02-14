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
        Schema::create('employee_addresses', function (Blueprint $table) {
            $table->id();
             $table->unsignedBigInteger('employee_id');

        // Address of Staying
        $table->string('stay_address_1')->nullable();
        $table->string('stay_address_2')->nullable();
        $table->string('stay_address_3')->nullable();
        $table->string('stay_address_4')->nullable();
        $table->string('stay_address_other')->nullable();

        // Address in OFWAS
        $table->string('ofwas_address_1')->nullable();
        $table->string('ofwas_address_2')->nullable();
        $table->string('ofwas_address_3')->nullable();
        $table->string('ofwas_address_4')->nullable();
        $table->string('ofwas_address_other')->nullable();

        // Utilities
        $table->string('utilities')->nullable();            // yes / no
        $table->string('utilities_effective')->nullable();  // date
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_addresses');
    }
};
