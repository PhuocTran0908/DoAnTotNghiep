<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCmsFooter extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cms_footer', function (Blueprint $table) {
            $table->bigIncrements('footer_id');
            $table->string('footer_title',255);
            $table->text('footer_data');
            $table->boolean('is_main_footer')->default(0);
            $table->integer('footer_author');
            $table->string('footer_status',20)->default('published');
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
