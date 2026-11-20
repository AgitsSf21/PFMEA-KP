<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDfmeaApprovalsTable extends Migration
{
    public function up()
    {
        Schema::create('dfmea_approvals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('dfmea_header_id');
            $table->integer('step');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->text('notes')->nullable();
            $table->timestamp('acted_at')->nullable();
            $table->timestamps();

            $table->foreign('dfmea_header_id')->references('id')->on('dfmea_headers')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('dfmea_approvals');
    }
}
