<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CmsContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cms_contract', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('maps');
            $table->text('address');
            $table->string('phone');
            $table->string('email');
            $table->string('timeopen');
            $table->string('customername');
            $table->string('customeremail');
            $table->string('customerphone');
            $table->string('customeraddress');
            $table->text('customermess');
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
        //
        Schema::dropIfExists('cms_contract');
    }
}
