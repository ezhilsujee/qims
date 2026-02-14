<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('sub_projects', function (Blueprint $table) {
            $table->integer('line_no')->nullable()->after('description');
            $table->decimal('qty', 10, 2)->nullable()->after('line_no');
            $table->string('uom', 50)->nullable()->after('qty');
            $table->decimal('unit_price', 12, 2)->nullable()->after('uom');
            $table->decimal('amount', 14, 2)->nullable()->after('unit_price');
        });
    }

    public function down()
    {
        Schema::table('sub_projects', function (Blueprint $table) {
            $table->dropColumn([
                'line_no',
                'qty',
                'uom',
                'unit_price',
                'amount'
            ]);
        });
    }
};
