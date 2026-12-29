<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CmsModuleAddIconTitleUrlButton extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cms_module', function (Blueprint $table) {
            $table->string('module_icon_button',255)->nullable()->after('module_title_button');
            $table->string('module_title_url_button',255)->nullable()->after('module_url_button');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cms_module', function (Blueprint $table) {
            //
        });
    }
}
