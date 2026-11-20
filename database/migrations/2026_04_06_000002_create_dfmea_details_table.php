<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDfmeaDetailsTable extends Migration
{
    public function up()
    {
        Schema::create('dfmea_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('dfmea_header_id');

            // Item / Function
            $table->string('item_function')->nullable();
            $table->string('failure_mode')->nullable();
            $table->string('potential_effect')->nullable();
            $table->string('severity')->nullable();      // S (1-10)
            $table->string('classification')->nullable(); // Karakteristik khusus

            // Cause & Prevention
            $table->string('potential_cause')->nullable();
            $table->string('occurrence')->nullable();    // O (1-10)
            $table->string('current_prevention')->nullable();

            // Detection
            $table->string('current_detection')->nullable();
            $table->string('detection')->nullable();     // D (1-10)
            $table->string('rpn')->nullable();           // RPN = S x O x D

            // Recommended Actions
            $table->string('recommended_action')->nullable();
            $table->string('responsibility')->nullable();
            $table->string('target_date')->nullable();

            // Result after action
            $table->string('action_taken')->nullable();
            $table->string('severity_after')->nullable();
            $table->string('occurrence_after')->nullable();
            $table->string('detection_after')->nullable();
            $table->string('rpn_after')->nullable();

            $table->timestamps();

            $table->foreign('dfmea_header_id')->references('id')->on('dfmea_headers')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('dfmea_details');
    }
}
