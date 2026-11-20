<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMasterCustomersTable extends Migration
{
    public function up()
    {
        Schema::create('master_customers', function (Blueprint $table) {
            $table->id();
            $table->enum('category', ['OEM', 'EXPORT', 'NONAUTO'])->default('OEM');
            $table->string('name', 100);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('master_customers');
    }
}
