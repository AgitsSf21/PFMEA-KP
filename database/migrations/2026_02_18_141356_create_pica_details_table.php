<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePicaDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('pica_details')) {
            Schema::create('pica_details', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pica_id')->constrained()->onDelete('cascade');

                // Type Data
                $table->enum('type', [
                    'why_occurs',
                    'why_flow_out',
                    'countermeasure_occurs',
                    'countermeasure_flow_out'
                ]);

                // Untuk 5 Why
                $table->string('category')->nullable();
                $table->text('why1')->nullable();
                $table->text('why2')->nullable();
                $table->text('why3')->nullable();
                $table->text('why4')->nullable();
                $table->text('why5')->nullable();

                // Untuk Countermeasure
                $table->text('description')->nullable();
                $table->string('pic')->nullable();
                $table->date('due_date')->nullable();
                $table->string('status')->nullable();
                $table->string('admin_action')->nullable();
                $table->string('evidence')->nullable();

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
        Schema::dropIfExists('pica_details');
    }
}
