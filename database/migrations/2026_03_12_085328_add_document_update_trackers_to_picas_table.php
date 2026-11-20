<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDocumentUpdateTrackersToPicasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('picas', function (Blueprint $table) {
            $table->timestamp('pfmea_updated_at')->nullable()->after('pfmea_pic_id');
            $table->timestamp('dfmea_updated_at')->nullable()->after('dfmea_pic_id');
            $table->timestamp('qcpc_updated_at')->nullable()->after('qcpc_pic_id');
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
            $table->dropColumn(['pfmea_updated_at', 'dfmea_updated_at', 'qcpc_updated_at']);
        });
    }
}
