<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCmsDataContactsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cms_data_contact', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('customer_name',255);
            $table->string('customer_phone',255);
            $table->string('customer_email',255)->nullable();
            $table->string('customer_address',255)->nullable();
            $table->text('customer_message')->nullable();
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

    }
}
