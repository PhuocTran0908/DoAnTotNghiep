<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCmsGalleriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cms_galleries', function (Blueprint $table) {
            $table->bigIncrements('gallery_id');
            $table->string('gallery_title',255);
            $table->string('gallery_slug',255);
            $table->string('gallery_type',255);
            $table->text('gallery_sapo')->nullable();
            $table->string('gallery_thumbnail',255)->nullable();
            $table->string('gallery_thumbnail_alt',255)->nullable();
            $table->string('gallery_thumbnail_title',255)->nullable();
            $table->string('gallery_status',255)->default('draft');
            $table->longText('gallery_content')->nullable();
            $table->string('meta_title',255)->nullable();
            $table->string('meta_key',255)->nullable();
            $table->string('meta_description',255)->nullable();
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
