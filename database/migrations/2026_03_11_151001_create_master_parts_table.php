<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMasterPartsTable extends Migration
{
    public function up()
    {
        Schema::create('master_parts', function (Blueprint $table) {
            $table->id();
            $table->string('part_number', 100)->unique();
            $table->string('part_name', 200);
            $table->string('model', 100)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('master_parts');
    }
}
