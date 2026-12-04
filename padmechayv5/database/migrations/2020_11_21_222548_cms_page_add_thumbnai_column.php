<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CmsPageAddThumbnaiColumn extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cms_pages', function (Blueprint $table) {
            $table->string('page_thumbnail',255)->nullable()->after('page_module_blade');
            $table->string('page_thumbnail_alt',255)->nullable()->after('page_thumbnail');
            $table->string('page_thumbnail_title',255)->nullable()->after('page_thumbnail_alt');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cms_pages', function (Blueprint $table) {
            //
        });
    }
}
