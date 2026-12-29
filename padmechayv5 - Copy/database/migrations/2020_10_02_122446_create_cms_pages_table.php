<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCmsPagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cms_pages', function (Blueprint $table) {
            $table->bigIncrements('page_id');
            $table->string('page_name',255);
            $table->string('page_slug',255);
            $table->string('page_modules',255);
            $table->integer('page_author');
            $table->string('page_status',255)->default('published');
            $table->string('meta_title',255)->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_key')->nullable();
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
        Schema::dropIfExists('cms_pages');
    }
}
