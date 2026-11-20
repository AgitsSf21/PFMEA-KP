<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRevisionDescriptionToDfmeaHeadersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dfmea_headers', function (Blueprint $table) {
            $table->text('revision_description')->nullable()->after('revision');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('dfmea_headers', function (Blueprint $table) {
            $table->dropColumn('revision_description');
        });
    }
}
