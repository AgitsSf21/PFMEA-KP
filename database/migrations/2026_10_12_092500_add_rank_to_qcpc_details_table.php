<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('qcpc_details', function (Blueprint $table) {
            if (!Schema::hasColumn('qcpc_details', 'rank')) {
                $table->string('rank', 50)->nullable()->after('process_name');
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
        Schema::table('qcpc_details', function (Blueprint $table) {
            if (Schema::hasColumn('qcpc_details', 'rank')) {
                $table->dropColumn('rank');
            }
        });
    }
};
