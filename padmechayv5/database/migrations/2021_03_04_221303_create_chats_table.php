<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateChatsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Schema::create('chats', function (Blueprint $table) {
        //     $table->bigIncrements('id');
        //     $table->integer('user_id', 11);
        //     $table->longText('message')->nullable();
        //     $table->timestamps();
        //     $table->integer('status')->default(1)->nullable();
        // });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('chats');
    }
}
