<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRevisionFieldsToPfmeaHeaderTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pfmea_header', function (Blueprint $table) {
            if (!Schema::hasColumn('pfmea_header', 'revision')) {
                $table->string('revision')->default('01')->nullable()->after('pfmea_revision');
            }
            if (!Schema::hasColumn('pfmea_header', 'revision_description')) {
                $table->text('revision_description')->nullable()->after('revision');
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
        Schema::table('pfmea_header', function (Blueprint $table) {
            if (Schema::hasColumn('pfmea_header', 'revision_description')) {
                $table->dropColumn('revision_description');
            }
            if (Schema::hasColumn('pfmea_header', 'revision')) {
                $table->dropColumn('revision');
            }
        });
    }
}
