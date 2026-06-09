<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_infos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('father_name',64);
            $table->string('mother_name',64);
            $table->string('gender',8);
            $table->string('date_of_birth');
            $table->text('present_address');
            $table->text('permanent_address');
            $table->string('country',32);
            $table->string('nid_number')->nullable()->unique();
            $table->string('pid_number')->nullable()->unique();
            $table->string('nationality',32);
            $table->string('language',32);
            $table->string('religion',32);
            $table->string('blood_group',8);
            $table->string('designation',64);
            $table->string('institute');
            $table->string('field_of_expertise');
            $table->string('whats_app_number',32);
            $table->text('objective_in_octophin');
            $table->string('aggreement_approved',8);
            $table->string('signature');
            $table->string('photo');
            $table->string('fb_link',191)->unique()->nullable();
            $table->string('insta_link',191)->unique()->nullable();
            $table->string('twt_link',191)->unique()->nullable();
            $table->string('in_link',191)->unique()->nullable();
            $table->string('skype_id',191)->unique()->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_infos');
    }
}
