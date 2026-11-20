<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRevisionToDfmeaDetailsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('dfmea_details') && !Schema::hasColumn('dfmea_details', 'revision')) {
            Schema::table('dfmea_details', function (Blueprint $table) {
                $table->string('revision')->nullable()->after('dfmea_header_id');
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('dfmea_details') && Schema::hasColumn('dfmea_details', 'revision')) {
            Schema::table('dfmea_details', function (Blueprint $table) {
                $table->dropColumn('revision');
            });
        }
    }
}
