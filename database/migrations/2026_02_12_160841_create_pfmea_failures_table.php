<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class CreatePfmeaFailuresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('pfmea_failures')) {
            Schema::create('pfmea_failures', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->id();
                $table->foreignId('pfmea_header_id')->constrained('pfmea_headers')->onDelete('cascade');
                $table->foreignId('process_id')->nullable()->constrained('processes')->onDelete('set null');

                // Failure Analysis
                $table->text('failure_mode')->nullable();
                $table->text('failure_effect')->nullable();
                $table->integer('severity')->nullable();
                $table->text('failure_cause')->nullable();
                $table->text('current_prevention')->nullable();
                $table->integer('occurrence')->nullable();
                $table->text('current_detection')->nullable();
                $table->integer('detection')->nullable();

                // PFMEA Scoring
                $table->integer('pfmea_ap')->nullable();
                $table->text('special_characteristics')->nullable();
                $table->integer('pfmea_rank')->nullable();

                // Action Items
                $table->text('prevention_action')->nullable();
                $table->text('detection_action')->nullable();
                $table->string('responsible_person')->nullable();
                $table->date('target_completion')->nullable();
                $table->string('status')->nullable();
                $table->text('action_taken')->nullable();
                $table->date('completion_date')->nullable();

                // Optimized PFMEA
                $table->integer('new_severity')->nullable();
                $table->integer('new_occurrence')->nullable();
                $table->integer('new_detection')->nullable();
                $table->integer('sp_product')->nullable();
                $table->integer('pfmea_ap_optimization')->nullable();

                // Additional
                $table->text('remark')->nullable();

                $table->timestamps();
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
        Schema::dropIfExists('pfmea_failures');
    }
}
