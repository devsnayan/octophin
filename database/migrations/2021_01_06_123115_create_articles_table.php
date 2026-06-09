<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArticlesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('article_title')->unique();
            $table->string('article_slug')->unique();
            $table->text('article_summery');
            $table->unsignedBigInteger('magazine_id')->index();
            $table->string('author_name');
            $table->string('issue_number')->nullable();
            $table->string('article_file');
            $table->string('status')->default('pending');
            $table->unsignedBigInteger('publisher_id')->index();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('magazine_id')->references('id')->on('magazines')->onDelete('cascade');
            $table->foreign('publisher_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('articles');
    }
}
