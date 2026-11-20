<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePfmeaRevisionHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pfmea_revision_histories', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('pfmea_header_id')->index();
            $table->string('revision')->default('01');
            $table->text('description')->nullable();
            $table->string('engineer')->nullable();
            $table->date('revision_date')->nullable();
            $table->boolean('is_processed')->default(false);
            $table->text('notes')->nullable();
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
        Schema::dropIfExists('pfmea_revision_histories');
    }
}
