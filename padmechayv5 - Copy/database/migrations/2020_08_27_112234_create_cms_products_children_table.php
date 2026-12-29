<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCmsProductsChildrenTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cms_products_child', function (Blueprint $table) {
            $table->bigIncrements('product_child_id');
            $table->bigInteger('product_id');
            $table->text('product_name');
            $table->text('product_sapo')->nullable();
            $table->longText('product_content')->nullable();
            $table->integer('product_price')->nullable();
            $table->integer('product_price_sale')->nullable();
            $table->longText('product_image')->nullable();
            $table->integer('product_quantity')->nullable();
            $table->string('product_status',20);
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
        Schema::dropIfExists('cms_products_child');
    }
}
