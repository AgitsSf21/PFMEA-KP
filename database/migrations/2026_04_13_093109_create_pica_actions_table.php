<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePicaActionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pica_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pica_id')->constrained('picas')->onDelete('cascade');
            $table->enum('action_type', ['temporary', 'permanent']);
            $table->text('description');
            $table->foreignId('dept_head_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('dept_head_name')->nullable();
            $table->enum('dept_head_approval', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('dept_head_evidence')->nullable();
            $table->text('dept_head_reject_reason')->nullable();
            $table->timestamp('dept_head_approved_at')->nullable();
            $table->foreignId('spv_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('spv_name')->nullable();
            $table->enum('spv_approval', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('spv_evidence')->nullable();
            $table->text('spv_reject_reason')->nullable();
            $table->timestamp('spv_approved_at')->nullable();
            $table->text('notes')->nullable();
            $table->integer('order_column')->default(0);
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
        Schema::dropIfExists('pica_actions');
    }
}
