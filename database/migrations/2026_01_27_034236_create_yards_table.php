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
       Schema::create('yards', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('client_id'); // foreign key to clients
            $table->string('yard_name'); // yard name or code
            $table->text('address')->nullable();
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('client_id')
                  ->references('id')
                  ->on('clients')
                  ->onDelete('cascade'); // if client deleted, delete its yards
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('yards');
    }
};
