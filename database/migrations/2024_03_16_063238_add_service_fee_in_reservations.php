<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddServiceFeeInReservations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->float('sub_total')->nullable();
            $table->integer('number_of_days')->nullable();
            $table->double('service_fee')->default(5);
        });

        DB::statement("UPDATE reservations SET service_fee = 6.50 WHERE currency_code = 'CAD'");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn('service_fee');
            $table->dropColumn('sub_total');
            $table->dropColumn('number_of_days');
        });
    }
}
