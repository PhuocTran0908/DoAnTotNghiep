<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CmsCategoryAddThumbnailColumn extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cms_category', function (Blueprint $table) {
            $table->string('category_thumbnail',255)->nullable()->after('category_title');
            $table->string('category_thumbnail_title',255)->nullable()->after('category_thumbnail');
            $table->string('category_thumbnail_alt',255)->nullable()->after('category_thumbnail_title');
            $table->string('category_modules',255)->nullable()->after('category_type');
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
