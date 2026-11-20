<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQcpcDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('qcpc_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('qcpc_header_id');
            $table->string('process_flow')->nullable();
            $table->string('process_name')->nullable();
            $table->string('best_condition')->nullable();
            $table->string('source')->nullable();
            $table->string('failure_mode')->nullable();
            $table->string('facility')->nullable();
            $table->string('equipment')->nullable();
            $table->string('parameter_check')->nullable();
            $table->string('standard')->nullable();
            $table->string('tools')->nullable();
            $table->string('method')->nullable();
            $table->string('pic')->nullable();
            $table->string('frequency')->nullable();
            $table->string('document')->nullable();
            $table->string('recording_process')->nullable();
            $table->string('improvement_process')->nullable();
            $table->timestamps();

            $table->foreign('qcpc_header_id')->references('id')->on('qcpc_headers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('qcpc_details');
    }
}
