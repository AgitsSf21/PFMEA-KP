<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProcessIdToPfmeaFailures extends Migration
{
    public function up()
    {
        Schema::table('pfmea_failures', function (Blueprint $table) {
            if (!Schema::hasColumn('pfmea_failures', 'process_id')) {
                // Simpan sebagai unsignedBigInteger nullable, FK ke pfmea_processes
                // (tanpa foreign key constraint untuk menghindari error jika tabel tidak ada)
                $table->unsignedBigInteger('process_id')->nullable()->after('pfmea_header_id');
            }
        });
    }

    public function down()
    {
        Schema::table('pfmea_failures', function (Blueprint $table) {
            if (Schema::hasColumn('pfmea_failures', 'process_id')) {
                $table->dropColumn('process_id');
            }
        });
    }
}
