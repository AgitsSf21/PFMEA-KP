<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class TransitionMasterCustomersToCategories extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('master_customers', 'category_id')) {
            Schema::table('master_customers', function (Blueprint $table) {
                $table->unsignedBigInteger('category_id')->nullable()->after('id');
            });
        }

        // Migrate existing enum data to master_categories if they don't exist
        $categories = ['OEM', 'EXPORT', 'NONAUTO'];
        foreach ($categories as $cat) {
            $existing = DB::table('master_categories')->where('name', $cat)->first();
            if (!$existing) {
                $catId = DB::table('master_categories')->insertGetId([
                    'name' => $cat,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $catId = $existing->id;
            }

            DB::table('master_customers')->where('category_id', null)->where('category', $cat)->update(['category_id' => $catId]);
        }

        // Use raw SQL to set NOT NULL and drop column to avoid doctrine/dbal requirement
        DB::statement('ALTER TABLE master_customers MODIFY category_id BIGINT UNSIGNED NOT NULL');

        Schema::table('master_customers', function (Blueprint $table) {
            if (Schema::hasColumn('master_customers', 'category')) {
                $table->dropColumn('category');
            }
            $table->foreign('category_id')->references('id')->on('master_categories')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('master_customers', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->enum('category', ['OEM', 'EXPORT', 'NONAUTO'])->default('OEM')->after('category_id');
        });

        // Revert data mapping
        $categories = DB::table('master_categories')->whereIn('name', ['OEM', 'EXPORT', 'NONAUTO'])->get();
        foreach ($categories as $cat) {
            DB::table('master_customers')->where('category_id', $cat->id)->update(['category' => $cat->name]);
        }

        Schema::table('master_customers', function (Blueprint $table) {
            $table->dropColumn('category_id');
        });
    }
}
