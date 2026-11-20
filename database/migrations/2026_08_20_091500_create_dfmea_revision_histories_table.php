<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDfmeaRevisionHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dfmea_revision_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('dfmea_header_id');
            $table->string('revision')->default('01');
            $table->text('description')->nullable();
            $table->string('engineer')->nullable();
            $table->date('revision_date')->nullable();
            $table->boolean('is_processed')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('dfmea_header_id')
                ->references('id')
                ->on('dfmea_headers')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('dfmea_revision_histories');
    }
}
