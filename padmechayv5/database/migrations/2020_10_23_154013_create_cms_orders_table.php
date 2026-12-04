<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCmsOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cms_order', function (Blueprint $table) {
            $table->bigIncrements('order_id');
            $table->string('order_customer',255);
            $table->text('order_address');
            $table->string('order_phone',255);
            $table->string('order_email',255)->nullable();
            $table->text('order_note')->nullable();
            $table->string('order_payment',255);
            $table->text('order_content');
            $table->integer('order_status')->default(1);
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
