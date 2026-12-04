<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOrderCodeCmsOrder extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('cms_order', 'order_code'))
        {
            Schema::table('cms_order', function (Blueprint $table) {
                $table->string('order_code',255)->after('order_id');
                $table->text('order_note_admin')->nullable()->after('order_note');
            });
        }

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
