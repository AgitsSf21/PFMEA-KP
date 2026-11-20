<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPicUserIdToPicaDetails extends Migration
{
    public function up()
    {
        Schema::table('pica_details', function (Blueprint $table) {
            if (!Schema::hasColumn('pica_details', 'pic_user_id')) {
                // Simpan user_id PIC yang dipilih dari dropdown
                $table->unsignedBigInteger('pic_user_id')->nullable()->after('pic');
                // Simpan status admin_action yang lebih detail
                $table->string('reject_reason')->nullable()->after('admin_action');
            }
        });
    }

    public function down()
    {
        Schema::table('pica_details', function (Blueprint $table) {
            $table->dropColumn(['pic_user_id', 'reject_reason']);
        });
    }
}
