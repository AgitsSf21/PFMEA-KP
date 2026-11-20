<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPicaDocumentReferences extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('picas', function (Blueprint $table) {
            // Document References
            $table->unsignedBigInteger('pfmea_id')->nullable()->after('document_type');
            $table->unsignedBigInteger('dfmea_id')->nullable()->after('pfmea_id');
            $table->unsignedBigInteger('qcpc_id')->nullable()->after('dfmea_id');

            // Document Part Names
            $table->string('pfmea_part_name')->nullable()->after('qcpc_id');
            $table->string('dfmea_part_name')->nullable()->after('pfmea_part_name');
            $table->string('qcpc_part_name')->nullable()->after('dfmea_part_name');

            // Support Team
            $table->text('need_support_team')->nullable()->after('qcpc_part_name');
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
            $table->dropColumn([
                'pfmea_id',
                'dfmea_id',
                'qcpc_id',
                'pfmea_part_name',
                'dfmea_part_name',
                'qcpc_part_name',
                'need_support_team'
            ]);
        });
    }
}
