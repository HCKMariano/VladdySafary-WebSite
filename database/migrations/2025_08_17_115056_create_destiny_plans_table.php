<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDestinyPlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('destiny_plans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('fk_idDestiny');
            $table->string('price', 25);
            $table->foreign('fk_idDestiny')->references('id')->on('destinies')->onDelete('CASCADE')->onUpgrade('CASCADE');
            $table->string('description', 20);
            $table->string('personnumber', 5);
            $table->string('distance', 25);
            $table->string('safetime', 25);
            $table->string('acommodation', 25);
            $table->longText('body');
            $table->softDeletes();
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
        Schema::dropIfExists('destiny_plans');
    }
}
