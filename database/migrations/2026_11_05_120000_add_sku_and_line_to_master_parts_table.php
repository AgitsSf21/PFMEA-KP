<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSkuAndLineToMasterPartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('master_parts', function (Blueprint $table) {
            if (!Schema::hasColumn('master_parts', 'sku')) {
                $table->string('sku', 50)->nullable()->after('id');
            }
            if (!Schema::hasColumn('master_parts', 'line')) {
                $table->string('line', 50)->nullable()->after('model');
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
        Schema::table('master_parts', function (Blueprint $table) {
            if (Schema::hasColumn('master_parts', 'sku')) {
                $table->dropColumn('sku');
            }
            if (Schema::hasColumn('master_parts', 'line')) {
                $table->dropColumn('line');
            }
        });
    }
}

