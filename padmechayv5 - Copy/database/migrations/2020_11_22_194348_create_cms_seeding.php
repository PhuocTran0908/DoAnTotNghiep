<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCmsSeeding extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cms_seeding', function (Blueprint $table) {
            $table->bigIncrements('seeding_id');
            $table->string('seeding_title',255);
            $table->longText('seeding_content');
            $table->string('seeding_type',255)->default('default');
            $table->integer('seeding_author');
            $table->string('seeding_status',255)->default('published');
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
        Schema::dropIfExists('cms_seeding');
    }
}
