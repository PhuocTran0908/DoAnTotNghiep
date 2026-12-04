<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCmsProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cms_products', function (Blueprint $table) {
            $table->bigIncrements('product_id');
            $table->text('product_name');
            $table->text('product_slug');
            $table->text('product_sapo')->nullable();
            $table->longText('product_content')->nullable();
            $table->integer('product_price')->nullable();
            $table->longText('product_image')->nullable();
            $table->integer('product_quantity')->nullable();
            $table->string('product_status',20);
            $table->integer('product_author');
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
        Schema::dropIfExists('cms_products');
    }
}
