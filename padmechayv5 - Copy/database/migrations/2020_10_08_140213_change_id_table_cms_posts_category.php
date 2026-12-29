<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeIdTableCmsPostsCategory extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('Cms_posts_category', function (Blueprint $table) {
            $table->renameColumn('post_id','item_id');
            $table->string('type',10)->default('post')->after('category_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Cms_posts_category', function (Blueprint $table) {
            //
        });
    }
}
