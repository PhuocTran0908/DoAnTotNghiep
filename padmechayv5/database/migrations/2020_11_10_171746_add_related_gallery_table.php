<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelatedGalleryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cms_galleries', function (Blueprint $table) {
            $table->string('gallery_related_image',255)->nullable()->after('gallery_content');
            $table->string('gallery_related_video',255)->nullable()->after('gallery_related_image');
            $table->string('gallery_related_post',255)->nullable()->after('gallery_related_video');
            $table->string('gallery_related_product',255)->nullable()->after('gallery_related_post');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cms_gallery', function (Blueprint $table) {
            //
        });
    }
}
