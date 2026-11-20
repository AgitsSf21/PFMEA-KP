<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRevisionCategoryToHeadersAndHistories extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('dfmea_headers') && !Schema::hasColumn('dfmea_headers', 'revision_category')) {
            Schema::table('dfmea_headers', function (Blueprint $table) {
                $table->string('revision_category')->nullable()->default('new')->after('revision_description');
            });
        }

        if (Schema::hasTable('dfmea_revision_histories') && !Schema::hasColumn('dfmea_revision_histories', 'revision_category')) {
            Schema::table('dfmea_revision_histories', function (Blueprint $table) {
                $table->string('revision_category')->nullable()->default('new')->after('description');
            });
        }

        foreach (['pfmea_header', 'pfmea_headers'] as $pTable) {
            if (Schema::hasTable($pTable) && !Schema::hasColumn($pTable, 'revision_category')) {
                Schema::table($pTable, function (Blueprint $table) {
                    $table->string('revision_category')->nullable()->default('new')->after('revision_description');
                });
            }
        }

        if (Schema::hasTable('pfmea_revision_histories') && !Schema::hasColumn('pfmea_revision_histories', 'revision_category')) {
            Schema::table('pfmea_revision_histories', function (Blueprint $table) {
                $table->string('revision_category')->nullable()->default('new')->after('description');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('dfmea_headers') && Schema::hasColumn('dfmea_headers', 'revision_category')) {
            Schema::table('dfmea_headers', function (Blueprint $table) {
                $table->dropColumn('revision_category');
            });
        }

        if (Schema::hasTable('dfmea_revision_histories') && Schema::hasColumn('dfmea_revision_histories', 'revision_category')) {
            Schema::table('dfmea_revision_histories', function (Blueprint $table) {
                $table->dropColumn('revision_category');
            });
        }

        foreach (['pfmea_header', 'pfmea_headers'] as $pTable) {
            if (Schema::hasTable($pTable) && Schema::hasColumn($pTable, 'revision_category')) {
                Schema::table($pTable, function (Blueprint $table) {
                    $table->dropColumn('revision_category');
                });
            }
        }

        if (Schema::hasTable('pfmea_revision_histories') && Schema::hasColumn('pfmea_revision_histories', 'revision_category')) {
            Schema::table('pfmea_revision_histories', function (Blueprint $table) {
                $table->dropColumn('revision_category');
            });
        }
    }
}
