<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePicasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('picas', function (Blueprint $table) {
            $table->id();

            // Informasi Umum
            $table->string('nomor_pica')->nullable();
            $table->string('judul_pica');
            $table->string('sheet'); // Function, Appearance, Dimension
            $table->string('customer');

            // Informasi Part
            $table->string('part_number');
            $table->string('part_name');
            $table->string('model')->nullable();
            $table->integer('qty_defect');
            $table->string('class_problem');
            $table->string('location')->nullable();
            $table->text('problem_definition');

            // Additional Action
            $table->text('temporary_action')->nullable();
            $table->text('permanent_action')->nullable();

            // Notes
            $table->text('notes_entity')->nullable();
            $table->text('corrective_action')->nullable();
            $table->text('notes_reviewer');
            $table->string('document_type');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('picas');
    }
}
