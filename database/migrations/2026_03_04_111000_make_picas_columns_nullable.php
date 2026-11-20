<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MakePicasColumns2026031104Nullable extends Migration
{
    public function up()
    {
        Schema::table('picas', function (Blueprint $table) {
            $table->string('judul_pica')->nullable()->change();
            $table->string('sheet')->nullable()->change();
            $table->string('customer')->nullable()->change();
            $table->string('part_number')->nullable()->change();
            $table->string('part_name')->nullable()->change();
            $table->integer('qty_defect')->nullable()->change();
            $table->string('class_problem')->nullable()->change();
            $table->text('problem_definition')->nullable()->change();
            $table->text('notes_reviewer')->nullable()->change();
            $table->string('document_type')->nullable()->change();
        });
    }

    public function down()
    {
        // Tidak di-rollback karena data existing mungkin sudah ada nilai null
    }
}
