<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('student_infos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id')->index();
            $table->string('whatsapp_number',32)->nullable();
            $table->string('gender',16)->nullable();
            $table->string('country',64)->nullable();
            $table->string('nationality',64)->nullable();
            $table->string('language',64)->nullable();
            $table->string('speak_in_english',8)->nullable();
            $table->string('designation',64)->nullable();
            $table->string('institute',128)->nullable();
            $table->string('field_of_expertise',64)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('student_infos');
    }
}
