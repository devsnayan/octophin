<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCertificatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->string('certification_title',128)->nullable();
            $table->string('certification_title_left_icon')->nullable();
            $table->string('certification_title_right_icon')->nullable();
            $table->string('student_name_left_icon')->nullable();
            $table->string('student_name_right_icon')->nullable();
            $table->text('certification_description')->nullable();
            $table->string('description_left_icon')->nullable();
            $table->string('description_right_icon')->nullable();
            $table->string('signature_one_img')->nullable();
            $table->string('signature_two_img')->nullable();
            $table->string('brand_logo_one')->nullable();
            $table->string('brand_logo_two')->nullable();
            $table->string('status',64)->default('disable');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('certificates');
    }
}
