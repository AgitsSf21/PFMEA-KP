<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPfmeaPicIdToPicas extends Migration
{
    public function up()
    {
        Schema::table('picas', function (Blueprint $table) {
            if (!Schema::hasColumn('picas', 'pfmea_pic_id')) {
                $table->unsignedBigInteger('pfmea_pic_id')->nullable()->after('pfmea_part_name');
            }
        });
    }

    public function down()
    {
        Schema::table('picas', function (Blueprint $table) {
            if (Schema::hasColumn('picas', 'pfmea_pic_id')) {
                $table->dropColumn('pfmea_pic_id');
            }
        });
    }
}
