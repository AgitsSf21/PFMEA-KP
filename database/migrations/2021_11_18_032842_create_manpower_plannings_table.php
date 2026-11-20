<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateManpowerPlanningsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('manpower_plannings')) {
            Schema::create('manpower_plannings', function (Blueprint $table) {

                $table->id();
                $table->string('mpp_number')->unique();
                $table->integer('period');
                $table->unsignedBigInteger('dept_id');
                $table->unsignedBigInteger('section_id');
                $table->integer('additional');
                $table->integer('reduce');
                $table->enum('source', ['internal', 'external']);
                $table->timestamps();
                $table->softDeletes();

                if (Schema::hasTable('departments')) {
                    $table->foreign('dept_id')
                        ->references('id')
                        ->on('departments')
                        ->onDelete('cascade');
                }

                if (Schema::hasTable('sections')) {
                    $table->foreign('section_id')
                        ->references('id')
                        ->on('sections')
                        ->onDelete('cascade');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('manpower_plannings');
    }
}
