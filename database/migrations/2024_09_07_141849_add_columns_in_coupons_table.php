<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->integer('price')->default(5)->after('reservation_id');
            $table->integer('location_id')->after('price')->nullable();
            $table->integer('day')->after('location_id')->nullable()->comments('package duration in days');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->dropColumn('price');
            $table->dropColumn('location_id');
            $table->dropColumn('day');
        });
    }
};
