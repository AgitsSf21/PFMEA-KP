<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('internal_documents', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20)->default('IK'); // IK, SOP, FORM
            $table->string('document_number')->index();
            $table->string('title');
            $table->string('process_name')->nullable();
            $table->string('revision', 50)->default('00');
            $table->date('effective_date')->nullable();
            $table->string('status', 30)->default('Active'); // Active, Obsolete, Draft
            $table->string('approved_by')->nullable();
            $table->string('checked_by')->nullable();
            $table->string('prepared_by')->nullable();
            $table->text('purpose')->nullable();
            $table->text('scope')->nullable();
            $table->json('definitions')->nullable();
            $table->json('reference_documents')->nullable();
            $table->json('steps')->nullable();
            $table->json('change_history')->nullable();
            $table->string('file_path')->nullable();
            $table->string('original_filename')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index(['type', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('internal_documents');
    }
};
