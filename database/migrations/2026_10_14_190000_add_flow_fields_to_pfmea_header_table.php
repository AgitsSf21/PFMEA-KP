<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pfmea_header', function (Blueprint $table) {
            if (!Schema::hasColumn('pfmea_header', 'type_doc')) {
                $table->string('type_doc', 50)->default('PFMEA')->nullable()->after('confidentiality_level');
            }
            if (!Schema::hasColumn('pfmea_header', 'documents')) {
                $table->text('documents')->nullable()->after('type_doc');
            }
            if (!Schema::hasColumn('pfmea_header', 'created_by_user')) {
                $table->string('created_by_user')->nullable()->after('status');
            }
            if (!Schema::hasColumn('pfmea_header', 'created_by_user_id')) {
                $table->unsignedBigInteger('created_by_user_id')->nullable()->after('created_by_user');
            }
            if (!Schema::hasColumn('pfmea_header', 'current_pic_dept')) {
                $table->string('current_pic_dept', 100)->nullable()->after('created_by_user_id');
            }
            if (!Schema::hasColumn('pfmea_header', 'is_completed')) {
                $table->boolean('is_completed')->default(false)->after('current_pic_dept');
            }
            if (!Schema::hasColumn('pfmea_header', 'flow_code')) {
                $table->string('flow_code', 50)->nullable()->after('is_completed');
            }
            if (!Schema::hasColumn('pfmea_header', 'current_step')) {
                $table->integer('current_step')->default(1)->after('flow_code');
            }
            if (!Schema::hasColumn('pfmea_header', 'current_action')) {
                $table->string('current_action', 100)->nullable()->after('current_step');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pfmea_header', function (Blueprint $table) {
            $columns = [
                'type_doc',
                'documents',
                'created_by_user',
                'created_by_user_id',
                'current_pic_dept',
                'is_completed',
                'flow_code',
                'current_step',
                'current_action',
            ];
            foreach ($columns as $column) {
                if (Schema::hasColumn('pfmea_header', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
