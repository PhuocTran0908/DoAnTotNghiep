<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterColumnTableCmsDataContact extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cms_data_contact', function (Blueprint $table) {
            $table->string('customer_name', 255)->nullable()->change();
            $table->string('customer_phone', 255)->nullable()->change();
            $table->string('customer_email', 255)->nullable()->change();

            $table->string('customer_guest', 255)->nullable();
            $table->string('date', 255)->nullable();
            $table->string('time', 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cms_data_contact', function (Blueprint $table) {
            //
        });
    }
}
