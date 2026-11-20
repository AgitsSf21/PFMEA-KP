<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQcpcHeadersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('qcpc_headers', function (Blueprint $table) {
            $table->id();
            $table->string('document_number')->nullable();
            $table->string('publish_date')->nullable();
            $table->string('page')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('part_name')->nullable();
            $table->string('part_number')->nullable();
            $table->string('model')->nullable();
            $table->string('line')->nullable();
            $table->string('status')->default('Draft');
            $table->string('approval_status')->default('pending');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->integer('current_step')->default(1);
            $table->boolean('is_completed')->default(false);
            $table->timestamps();
            
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('qcpc_headers');
    }
}
