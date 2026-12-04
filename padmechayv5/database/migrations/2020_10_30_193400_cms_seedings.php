<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CmsSeedings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cms_seedings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->nullable();
            $table->string('image')->nullable();
            $table->string('titleImage')->nullable();
            $table->string('altImage')->nullable();
            $table->string('fullName')->nullable();
            $table->string('info');
            $table->string('content')->nullable();
            $table->string('timeBuy')->nullable();
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cms_seedings');
    }
}
