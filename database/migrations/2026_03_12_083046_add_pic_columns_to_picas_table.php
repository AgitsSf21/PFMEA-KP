<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPicColumnsToPicasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('picas', function (Blueprint $table) {
            $table->unsignedBigInteger('dfmea_pic_id')->nullable()->after('pfmea_pic_id');
            $table->unsignedBigInteger('qcpc_pic_id')->nullable()->after('dfmea_pic_id');

            // Foreign keys if necessary
            // $table->foreign('dfmea_pic_id')->references('id')->on('users')->onDelete('set null');
            // $table->foreign('qcpc_pic_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('picas', function (Blueprint $table) {
            $table->dropColumn(['dfmea_pic_id', 'qcpc_pic_id']);
        });
    }
}
