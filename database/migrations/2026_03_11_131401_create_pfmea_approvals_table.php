<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePfmeaApprovalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabel ini menyimpan record status approval per PFMEA per approver.
     * Untuk step 2 (paralel), akan ada 4 record sekaligus.
     * Sebuah step dianggap selesai jika semua record pada step tersebut = 'approved'.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pfmea_approvals', function (Blueprint $table) {
            $table->id();

            // Relasi ke pfmea_header (bigint, bukan unsigned)
            $table->bigInteger('pfmea_header_id');
            $table->index('pfmea_header_id'); // index tanpa FK constraint karena perbedaan tipe signed/unsigned

            // Relasi ke master approval (mengetahui step, label, is_parallel)
            $table->unsignedBigInteger('pfmea_approval_master_id');
            $table->foreign('pfmea_approval_master_id')->references('id')->on('pfmea_approval_masters')->onDelete('cascade');

            // Step approval (redundant dari master, untuk kemudahan query)
            $table->unsignedTinyInteger('step');

            // Apakah step ini paralel (redundant dari master)
            $table->boolean('is_parallel')->default(false);

            // Approver user
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            // Status: pending | approved | rejected
            // Untuk step paralel: pending = belum diproses oleh user ini
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');

            // Catatan dari approver (opsional untuk approve, wajib untuk reject)
            $table->text('notes')->nullable();

            // Waktu aksi approval/rejection
            $table->timestamp('acted_at')->nullable();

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
        Schema::dropIfExists('pfmea_approvals');
    }
}
