<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSnapshotsToRevisionHistoriesTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('dfmea_revision_histories')) {
            Schema::table('dfmea_revision_histories', function (Blueprint $table) {
                if (!Schema::hasColumn('dfmea_revision_histories', 'header_snapshot')) {
                    $table->json('header_snapshot')->nullable()->after('notes');
                }
                if (!Schema::hasColumn('dfmea_revision_histories', 'details_snapshot')) {
                    $table->json('details_snapshot')->nullable()->after('header_snapshot');
                }
            });
        }

        if (Schema::hasTable('pfmea_revision_histories')) {
            Schema::table('pfmea_revision_histories', function (Blueprint $table) {
                if (!Schema::hasColumn('pfmea_revision_histories', 'header_snapshot')) {
                    $table->json('header_snapshot')->nullable()->after('notes');
                }
                if (!Schema::hasColumn('pfmea_revision_histories', 'details_snapshot')) {
                    $table->json('details_snapshot')->nullable()->after('header_snapshot');
                }
            });
        }

        if (Schema::hasTable('qcpc_revision_histories')) {
            Schema::table('qcpc_revision_histories', function (Blueprint $table) {
                if (!Schema::hasColumn('qcpc_revision_histories', 'header_snapshot')) {
                    $table->json('header_snapshot')->nullable()->after('notes');
                }
                if (!Schema::hasColumn('qcpc_revision_histories', 'details_snapshot')) {
                    $table->json('details_snapshot')->nullable()->after('header_snapshot');
                }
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
        if (Schema::hasTable('dfmea_revision_histories')) {
            Schema::table('dfmea_revision_histories', function (Blueprint $table) {
                $table->dropColumn(['header_snapshot', 'details_snapshot']);
            });
        }

        if (Schema::hasTable('pfmea_revision_histories')) {
            Schema::table('pfmea_revision_histories', function (Blueprint $table) {
                $table->dropColumn(['header_snapshot', 'details_snapshot']);
            });
        }

        if (Schema::hasTable('qcpc_revision_histories')) {
            Schema::table('qcpc_revision_histories', function (Blueprint $table) {
                $table->dropColumn(['header_snapshot', 'details_snapshot']);
            });
        }
    }
}
