<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAgentSaleGalleriesTable extends Migration
{
    public function up()
    {
        Schema::create('agent_sale_galleries', function (Blueprint $table) {
           $table->id();
            $table->string('path')->nullable();
            $table->unsignedBigInteger('fk_idAgentSaleGallery');
            $table->foreign('fk_idAgentSaleGallery')->references('id')->on('agent_sales')->onDelete('CASCADE')->onUpgrade('CASCADE');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('agent_sale_galleries');
    }
}
