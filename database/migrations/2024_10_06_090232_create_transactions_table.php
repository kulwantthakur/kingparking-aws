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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_id');
            $table->string('amount')->comment('paid_usd from reservation table');
            $table->string('currency')->default('USD');
            $table->bigInteger('reservation_id');
            $table->timestamps();
        });

        foreach (DB::table('reservations')->get() as $reservation) {
            DB::table('transactions')->insert([
                'transaction_id' => $reservation->transaction_id,
                'amount' => $reservation->paid_usd,
                'currency' => $reservation->currency_code,
                'reservation_id' => $reservation->id
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('transactions');
    }
};
