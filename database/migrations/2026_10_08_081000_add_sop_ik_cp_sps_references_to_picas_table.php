<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSopIkCpSpsReferencesToPicasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('picas', function (Blueprint $table) {
            // SOP Reference
            $table->string('sop_number')->nullable()->after('qcpc_pic_id');
            $table->string('sop_part_name')->nullable()->after('sop_number');
            $table->unsignedBigInteger('sop_pic_id')->nullable()->after('sop_part_name');

            // IK Reference
            $table->string('ik_number')->nullable()->after('sop_pic_id');
            $table->string('ik_part_name')->nullable()->after('ik_number');
            $table->unsignedBigInteger('ik_pic_id')->nullable()->after('ik_part_name');

            // Contingency Plan Reference
            $table->string('contingency_number')->nullable()->after('ik_pic_id');
            $table->string('contingency_part_name')->nullable()->after('contingency_number');
            $table->unsignedBigInteger('contingency_pic_id')->nullable()->after('contingency_part_name');

            // SPS Reference
            $table->string('sps_number')->nullable()->after('contingency_pic_id');
            $table->string('sps_part_name')->nullable()->after('sps_number');
            $table->unsignedBigInteger('sps_pic_id')->nullable()->after('sps_part_name');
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
                'sop_number',
                'sop_part_name',
                'sop_pic_id',
                'ik_number',
                'ik_part_name',
                'ik_pic_id',
                'contingency_number',
                'contingency_part_name',
                'contingency_pic_id',
                'sps_number',
                'sps_part_name',
                'sps_pic_id',
            ]);
        });
    }
}
