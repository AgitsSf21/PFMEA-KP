<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPfmeaHeaderIdToQcpcHeadersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('qcpc_headers', function (Blueprint $table) {
            if (!Schema::hasColumn('qcpc_headers', 'pfmea_header_id')) {
                $table->unsignedBigInteger('pfmea_header_id')->nullable()->after('id');
            }
            $table->index('pfmea_header_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('qcpc_headers', function (Blueprint $table) {
            $table->dropIndex(['pfmea_header_id']);
            $table->dropColumn('pfmea_header_id');
        });
    }
}
