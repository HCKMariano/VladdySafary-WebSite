<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContactsTable extends Migration
{
    public function up()
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();

            $table->string('person_name', 255);
            $table->string('person_number', 255);
            $table->string('person_email', 255);

            $table->string('bookup_name', 255);
            $table->string('bookup_number', 255);
            $table->string('bookup_email', 255);

            $table->string('partner_name', 255);
            $table->string('partner_number', 255);
            $table->string('partner_email', 255);

            $table->string('supplier_name', 255);
            $table->string('supplier_number', 255);
            $table->string('supplier_email', 255);

            $table->string('emergency_number', 255);
            $table->string('human_resourcer_phone_number', 255);
            $table->string('company_address', 255);
            $table->string('time_table', 255);

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('contacts');
    }
}
