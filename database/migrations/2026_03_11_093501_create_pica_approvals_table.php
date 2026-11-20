<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePicaApprovalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pica_approvals', function (Blueprint $table) {
            $table->id();

            // Relasi ke pica
            $table->unsignedBigInteger('pica_id');
            $table->foreign('pica_id')->references('id')->on('picas')->onDelete('cascade');

            // Relasi ke master approval (mengetahui siapa approver & urutannya)
            $table->unsignedBigInteger('pica_approval_master_id');
            $table->foreign('pica_approval_master_id')->references('id')->on('pica_approval_masters')->onDelete('cascade');

            // Urutan approval (redundant dari master, untuk kemudahan query)
            $table->unsignedTinyInteger('order');

            // Approver user
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            // Status: pending | approved | rejected
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');

            // Catatan dari approver (opsional)
            $table->text('notes')->nullable();

            // Waktu aksi approval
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
        Schema::dropIfExists('pica_approvals');
    }
}
