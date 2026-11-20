<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFileTypeToPicaFiles extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('pica_files', function (Blueprint $table) {
            $table->string('file_type')->nullable()->default('bukti_temuan')->after('file_path');
            // file_type: 'bukti_temuan' | 'evidence_report'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('pica_files', function (Blueprint $table) {
            $table->dropColumn('file_type');
        });
    }
}
