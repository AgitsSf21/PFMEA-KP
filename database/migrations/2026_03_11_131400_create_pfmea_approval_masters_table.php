<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePfmeaApprovalMastersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * Flow approval PFMEA:
     * Step 1 (sequential)  : Dedy.S
     * Step 2 (paralel)     : Jakaria, Riky, Teguh, Ridwan — semua harus approve
     * Step 3 (sequential)  : Irfina.F (final)
     *
     * Kolom `step`        = urutan step dalam flow (1, 2, 3)
     * Kolom `is_parallel` = true jika step ini diproses secara paralel bersama user lain
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pfmea_approval_masters', function (Blueprint $table) {
            $table->id();

            // Urutan step dalam flow (1 = pertama, 2 = paralel, 3 = final)
            $table->unsignedTinyInteger('step');

            // Apakah step ini diproses paralel dengan user lain di step yang sama
            $table->boolean('is_parallel')->default(false);

            // Label/keterangan jabatan approver
            $table->string('label');

            // Foreign key ke tabel users
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->boolean('is_active')->default(true);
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
        Schema::dropIfExists('pfmea_approval_masters');
    }
}
