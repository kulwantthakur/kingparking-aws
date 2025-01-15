<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateLocationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('locations', function (Blueprint $table) {
            $table->after('cruise', function ($table) {

                $table->string('phone_number')->nullable();
                $table->string('state')->nullable();
                $table->string('fax_number')->nullable();
                // $table->string('timezone')->nullable();
                $table->string('postal_code')->nullable();
                $table->string('specific_direction')->nullable();
                $table->string('checkin_time')->nullable();
                // $table->string('trip_advisor_id')->nullable();
                $table->string('front_desk_officer')->nullable();
                $table->text('description')->nullable();
                $table->text('special_condition')->nullable();
                $table->tinyInteger('shuttle_available')->default(1);
                $table->text('shuttle_info_summary')->nullable();
                $table->text('shuttle_info_details')->nullable();
                $table->double('price')->nullable();
                // $table->smallInteger('is_booking_excluded')->default(0);
                // $table->string('from_time_1')->nullable();
                // $table->string('to_time_1')->nullable();
                // $table->string('frequency_1')->nullable();
                // $table->string('comment_1')->nullable();
                // $table->string('from_time_2')->nullable();
                // $table->string('to_time_2')->nullable();
                // $table->string('frequency_2')->nullable();
                // $table->text('comment_2')->nullable();
                // $table->string('coordinates_name')->nullable();
                $table->string('api_location')->default(1);
                $table->unsignedBigInteger('airport_id');
            });
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('locations', function (Blueprint $table) {
            $table->dropColumn('phone_number')->nullable();
            $table->dropColumn('state')->nullable();
            $table->dropColumn('fax_number')->nullable();
            // $table->dropColumn('timezone')->nullable();
            $table->dropColumn('postal_code')->nullable();
            $table->dropColumn('specific_direction')->nullable();
            $table->dropColumn('checkin_time')->nullable();
            // $table->dropColumn('trip_advisor_id')->nullable();
            $table->dropColumn('front_desk_officer')->nullable();
            $table->dropColumn('description')->nullable();
            $table->dropColumn('special_condition')->nullable();
            $table->dropColumn('shuttle_available')->default(1);
            $table->dropColumn('shuttle_info_summary')->nullable();
            $table->dropColumn('shuttle_info_details')->nullable();
            // $table->dropColumn('is_booking_excluded')->default(0);
            // $table->dropColumn('from_time_1')->nullable();
            // $table->dropColumn('to_time_1')->nullable();
            // $table->dropColumn('frequency_1')->nullable();
            // $table->dropColumn('comment_1')->nullable();
            // $table->dropColumn('from_time_2')->nullable();
            // $table->dropColumn('to_time_2')->nullable();
            // $table->dropColumn('frequency_2')->nullable();
            // $table->dropColumn('comment_2')->nullable();
            // $table->dropColumn('coordinates_name')->nullable();
            $table->dropColumn('api_location')->default(1);
            $table->dropColumn('airport_id');
        });
    }
}
