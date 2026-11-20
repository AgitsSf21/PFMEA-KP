<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddApprovalStatusToPfmeaHeader extends Migration
{
    public function up()
    {
        Schema::table('pfmea_header', function (Blueprint $table) {
            // Status keseluruhan approval PFMEA
            // pending     = belum ada yang approve
            // in_progress = step 1 done, step 2 sedang berjalan paralel
            // approved    = semua step done (fully approved)
            // rejected    = ada yang reject
            $table->enum('approval_status', ['pending', 'in_progress', 'approved', 'rejected'])
                  ->default('pending')
                  ->after('status');
        });
    }

    public function down()
    {
        Schema::table('pfmea_header', function (Blueprint $table) {
            $table->dropColumn('approval_status');
        });
    }
}
