<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsInWhatWeDosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('what_we_dos', function (Blueprint $table) {
            $table->string('title_bn')->nullable()->after('we_do_title');
            $table->text('description_bn')->nullable()->after('we_do_description');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('what_we_dos', function (Blueprint $table) {
            //
        });
    }
}
