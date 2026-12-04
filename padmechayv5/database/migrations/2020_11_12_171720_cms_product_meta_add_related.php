<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CmsProductMetaAddRelated extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cms_product_meta', function (Blueprint $table) {
            $table->string('product_related_image',255)->nullable()->after('product_sold');
            $table->string('product_related_video',255)->nullable()->after('product_related_image');
            $table->string('product_related_post',255)->nullable()->after('product_related_video');
            $table->string('product_related',255)->nullable()->after('product_related_post');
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
