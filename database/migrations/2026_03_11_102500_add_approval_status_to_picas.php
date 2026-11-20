<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddApprovalStatusToPicas extends Migration
{
    public function up()
    {
        Schema::table('picas', function (Blueprint $table) {
            // Status keseluruhan approval claim
            // pending    = belum ada yang approve
            // in_progress = sudah ada yang approve, tapi belum semua
            // approved   = semua 3 approver sudah approve
            // rejected   = ada yang reject
            $table->enum('approval_status', ['pending', 'in_progress', 'approved', 'rejected'])
                  ->default('pending')
                  ->after('status_claim');
        });
    }

    public function down()
    {
        Schema::table('picas', function (Blueprint $table) {
            $table->dropColumn('approval_status');
        });
    }
}
