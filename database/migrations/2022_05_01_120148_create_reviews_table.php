<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReviewsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->integer('location_id')->nullable();
            $table->integer('rating');
            $table->string('author_name');
            $table->text('review_text');
            $table->timestamp('review_date');
            $table->integer('review_date_int');
            $table->string('time_description');
            $table->float('overall_rating');
            $table->boolean('is_google_api')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reviews');
    }
}
