<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBodyMembersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('body_members', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('body_id')->index();
            $table->string('member_name',64);
            $table->string('member_designation',64);
            $table->string('phone_number',32)->unique()->nullable();
            $table->string('email_address',64)->unique();
            $table->text('short_description');
            $table->string('member_photo');
            $table->string('fb_link')->nullable();
            $table->string('insta_link')->nullable();
            $table->string('twt_link')->nullable();
            $table->string('in_link')->nullable();
            $table->string('skype_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('body_id')->references('id')->on('bodies')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('body_members');
    }
}
