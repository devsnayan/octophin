<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMembershipPricingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('membership_pricings', function (Blueprint $table) {
            $table->id();
            $table->string('price_table',32);
            $table->decimal('price',8,2);
            $table->string('duration',10);
            $table->string('currency',4)->default('bdt');
            $table->text('fecilities',150);
            $table->boolean('status')->default(1);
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
        Schema::dropIfExists('membership_pricings');
    }
}
