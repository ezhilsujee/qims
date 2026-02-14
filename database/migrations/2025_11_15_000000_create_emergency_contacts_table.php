<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmergencyContactsTable extends Migration
{
    public function up()
    {
        Schema::create('emergency_contacts', function (Blueprint $table) {
            $table->id();

            // Primary Contact (required)
            $table->string('primary_marital_status')->nullable();
            $table->string('primary_name');
            $table->string('primary_relationship')->nullable();
            $table->string('primary_hand_phone');
            $table->text('primary_address');

            // Singapore Contact 1
            $table->string('sg1_name')->nullable();
            $table->string('sg1_relationship')->nullable();
            $table->string('sg1_hand_phone')->nullable();
            $table->string('sg1_company')->nullable();
            $table->text('sg1_address')->nullable();

            // Singapore Contact 2
            $table->string('sg2_name')->nullable();
            $table->string('sg2_relationship')->nullable();
            $table->string('sg2_hand_phone')->nullable();
            $table->string('sg2_company')->nullable();
            $table->text('sg2_address')->nullable();

            // Home Town Contact 1 (required fields)
            $table->string('ht1_name');
            $table->string('ht1_relationship')->nullable();
            $table->string('ht1_hand_phone');
            $table->string('ht1_country');
            $table->text('ht1_address')->nullable();

            // Home Town Contact 2
            $table->string('ht2_name')->nullable();
            $table->string('ht2_relationship')->nullable();
            $table->string('ht2_hand_phone')->nullable();
            $table->string('ht2_country')->nullable();
            $table->text('ht2_address')->nullable();

            // verification
            $table->string('verified_by')->nullable();
            $table->date('verification_date')->nullable();

            $table->unsignedBigInteger('employee_id')->nullable(); // relation if any
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('emergency_contacts');
    }
}
