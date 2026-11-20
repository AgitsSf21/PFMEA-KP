<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDfmeaHeaderIdToPfmeaHeaderTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pfmea_header', function (Blueprint $table) {
            if (!Schema::hasColumn('pfmea_header', 'dfmea_header_id')) {
                $table->unsignedBigInteger('dfmea_header_id')->nullable()->after('id');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pfmea_header', function (Blueprint $table) {
            if (Schema::hasColumn('pfmea_header', 'dfmea_header_id')) {
                $table->dropColumn('dfmea_header_id');
            }
        });
    }
}
