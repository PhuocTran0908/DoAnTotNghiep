<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RecreateCmsModule extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cms_module', function (Blueprint $table) {
            $table->bigIncrements('module_id');
            $table->string('module_name',255);
            $table->string('module_background',255)->nullable();
            $table->text('module_description')->nullable();
            $table->longText('module_metadata');
            $table->string('module_type',255);
            $table->string('module_view_path',255)->nullable();
            $table->string('module_status',20)->default('published');
            $table->integer('module_author');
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
