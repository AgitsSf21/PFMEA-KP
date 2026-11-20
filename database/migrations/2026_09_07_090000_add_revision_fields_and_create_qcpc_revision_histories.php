<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddRevisionFieldsAndCreateQcpcRevisionHistories extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // 1. Tambahkan kolom revisi pada tabel qcpc_headers jika belum ada
        if (Schema::hasTable('qcpc_headers')) {
            Schema::table('qcpc_headers', function (Blueprint $table) {
                if (!Schema::hasColumn('qcpc_headers', 'revision')) {
                    $table->string('revision')->default('No Rev')->after('line');
                }
                if (!Schema::hasColumn('qcpc_headers', 'revision_category')) {
                    $table->string('revision_category')->nullable()->default('new')->after('revision');
                }
                if (!Schema::hasColumn('qcpc_headers', 'revision_description')) {
                    $table->text('revision_description')->nullable()->after('revision_category');
                }
            });
        }

        // 2. Buat tabel qcpc_revision_histories
        if (!Schema::hasTable('qcpc_revision_histories')) {
            Schema::create('qcpc_revision_histories', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('qcpc_header_id')->index();
                $table->string('revision')->default('No Rev');
                $table->string('revision_category')->nullable()->default('new');
                $table->date('revision_date')->nullable();
                $table->text('description')->nullable();
                $table->string('engineer')->nullable();
                $table->boolean('is_processed')->default(true);
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->foreign('qcpc_header_id')
                      ->references('id')
                      ->on('qcpc_headers')
                      ->onDelete('cascade');
            });
        }

        // 3. Inisialisasi catatan awal 'No Rev' untuk dokumen QCPC yang sudah ada
        if (Schema::hasTable('qcpc_headers') && Schema::hasTable('qcpc_revision_histories')) {
            $existingHeaders = DB::table('qcpc_headers')->get();
            foreach ($existingHeaders as $h) {
                $hasHistory = DB::table('qcpc_revision_histories')
                    ->where('qcpc_header_id', $h->id)
                    ->exists();

                if (!$hasHistory) {
                    DB::table('qcpc_revision_histories')->insert([
                        'qcpc_header_id'    => $h->id,
                        'revision'          => $h->revision ?: 'No Rev',
                        'revision_category' => $h->revision_category ?: 'new',
                        'revision_date'     => $h->publish_date ?: date('Y-m-d'),
                        'description'       => $h->revision_description ?: 'Dokumen rilis awal (Original Release)',
                        'engineer'          => 'Engineer',
                        'is_processed'      => true,
                        'created_at'        => now(),
                        'updated_at'        => now(),
                    ]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('qcpc_revision_histories');

        if (Schema::hasTable('qcpc_headers')) {
            Schema::table('qcpc_headers', function (Blueprint $table) {
                if (Schema::hasColumn('qcpc_headers', 'revision_description')) {
                    $table->dropColumn('revision_description');
                }
                if (Schema::hasColumn('qcpc_headers', 'revision_category')) {
                    $table->dropColumn('revision_category');
                }
                if (Schema::hasColumn('qcpc_headers', 'revision')) {
                    $table->dropColumn('revision');
                }
            });
        }
    }
}
