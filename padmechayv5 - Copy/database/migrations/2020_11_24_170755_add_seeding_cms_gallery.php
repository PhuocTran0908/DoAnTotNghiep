<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSeedingCmsGallery extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cms_galleries', function (Blueprint $table) {
            $table->integer('gallery_view')->default(1)->after('gallery_related_product');
            $table->integer('gallery_rate')->default(5)->after('gallery_view');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cms_galleries', function (Blueprint $table) {
            //
        });
    }
}
