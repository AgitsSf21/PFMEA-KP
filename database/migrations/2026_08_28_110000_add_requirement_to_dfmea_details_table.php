<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('dfmea_details') && !Schema::hasColumn('dfmea_details', 'requirement')) {
            Schema::table('dfmea_details', function (Blueprint $table) {
                $table->text('requirement')->nullable()->after('item_function');
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('dfmea_details') && Schema::hasColumn('dfmea_details', 'requirement')) {
            Schema::table('dfmea_details', function (Blueprint $table) {
                $table->dropColumn('requirement');
            });
        }
    }
};
