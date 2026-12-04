<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCmsProductAttributeValuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cms_product_attribute_value', function (Blueprint $table) {
            $table->bigInteger('product_id');
            $table->bigInteger('child_product_id');
            $table->integer('attribute_id');
            $table->string('attribute_value',255);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cms_product_attribute_value');
    }
}
