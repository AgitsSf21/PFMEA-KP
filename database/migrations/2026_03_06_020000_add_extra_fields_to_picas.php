<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExtraFieldsToPicas extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('picas', function (Blueprint $table) {
            $table->string('load_number')->nullable()->after('customer');
            $table->string('group')->nullable()->after('load_number');
            $table->string('status_part')->nullable()->after('group');   // pending, repair, replacement
            $table->string('status_claim')->nullable()->after('status_part'); // official, unofficial
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('picas', function (Blueprint $table) {
            $table->dropColumn(['load_number', 'group', 'status_part', 'status_claim']);
        });
    }
}
