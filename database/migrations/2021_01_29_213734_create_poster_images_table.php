<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePosterImagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('poster_images', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('fact_poster_id')->index();
            $table->string('poster_image');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('fact_poster_id')->references('id')->on('fact_posters')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('poster_images');
    }
}
