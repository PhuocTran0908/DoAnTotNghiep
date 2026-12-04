<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CmsFooter extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cms_footers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title');
            $table->longText('footer_title')->nullable();
            $table->longText('footer_description')->nullable();
            $table->longText('footer_contact_info')->nullable();
            $table->longText('footer_copyright')->nullable();
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->timestamps();
            $table->smallInteger('status')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cms_footers');
    }
}
