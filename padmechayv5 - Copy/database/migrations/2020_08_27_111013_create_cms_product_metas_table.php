<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCmsProductMetasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cms_product_meta', function (Blueprint $table) {
            $table->bigIncrements('product_meta_id');
            $table->bigInteger('product_id');
            $table->integer('product_price_sale')->nullable();
            $table->string('product_type',20)->nullable();
            $table->integer('product_rate')->nullable();
            $table->text('meta_value');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cms_product_meta');
    }
}
