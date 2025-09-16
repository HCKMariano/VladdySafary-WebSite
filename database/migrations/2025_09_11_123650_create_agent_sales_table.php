<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAgentSalesTable extends Migration
{
    public function up()
    {
        Schema::create('agent_sales', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->string('province', 50);
            $table->string('localization', 50);
            $table->string('brand', 255);
            $table->string('model', 255);
            $table->string('colour', 20);
            $table->integer('madeyear');
            $table->integer('unitprice');
            $table->string('image');
            $table->longText('body');
            $table->string('placenumb', 25);
            $table->integer('doornumb');
            $table->string('kilometer', 25);
            $table->string('conditionterms', 20);
            $table->string('fioultype', 20);
            $table->string('status', 10);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('agent_sales');
    }
}
