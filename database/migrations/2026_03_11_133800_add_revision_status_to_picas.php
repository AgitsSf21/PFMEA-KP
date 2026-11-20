<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddRevisionStatusToPicas extends Migration
{
    public function up()
    {
        // Ubah enum approval_status di tabel picas untuk menambah 'need_revision'
        DB::statement("ALTER TABLE picas MODIFY COLUMN approval_status ENUM('pending','in_progress','approved','rejected','need_revision') DEFAULT 'pending'");

        // Ubah enum status di tabel pica_approvals untuk menambah 'revised'
        DB::statement("ALTER TABLE pica_approvals MODIFY COLUMN status ENUM('pending','approved','rejected','revised') DEFAULT 'pending'");
    }

    public function down()
    {
        DB::statement("ALTER TABLE picas MODIFY COLUMN approval_status ENUM('pending','in_progress','approved','rejected') DEFAULT 'pending'");
        DB::statement("ALTER TABLE pica_approvals MODIFY COLUMN status ENUM('pending','approved','rejected') DEFAULT 'pending'");
    }
}
