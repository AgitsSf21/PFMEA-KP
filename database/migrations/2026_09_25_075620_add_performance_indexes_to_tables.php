<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class AddPerformanceIndexesToTables extends Migration
{
    /**
     * Helper to safely add an index if it doesn't already exist.
     */
    private function addIndexSafely(string $table, $columns, string $indexName): void
    {
        if (!Schema::hasTable($table)) {
            return;
        }

        // Ensure all target columns exist in table
        $cols = is_array($columns) ? $columns : [$columns];
        foreach ($cols as $col) {
            if (!Schema::hasColumn($table, $col)) {
                return;
            }
        }

        try {
            $existing = DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName]);
            if (empty($existing)) {
                Schema::table($table, function (Blueprint $t) use ($columns, $indexName) {
                    $t->index($columns, $indexName);
                });
            }
        } catch (\Exception $e) {
            Log::warning("Skipped adding index {$indexName} on {$table}: " . $e->getMessage());
        }
    }

    /**
     * Helper to safely drop an index if it exists.
     */
    private function dropIndexSafely(string $table, string $indexName): void
    {
        if (!Schema::hasTable($table)) {
            return;
        }

        try {
            $existing = DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName]);
            if (!empty($existing)) {
                Schema::table($table, function (Blueprint $t) use ($indexName) {
                    $t->dropIndex($indexName);
                });
            }
        } catch (\Exception $e) {
            Log::warning("Skipped dropping index {$indexName} on {$table}: " . $e->getMessage());
        }
    }

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // 1. Picas table
        $this->addIndexSafely('picas', 'nomor_pica', 'idx_picas_nomor_pica');
        $this->addIndexSafely('picas', 'approval_status', 'idx_picas_approval_status');
        $this->addIndexSafely('picas', 'status_claim', 'idx_picas_status_claim');
        $this->addIndexSafely('picas', 'part_number', 'idx_picas_part_number');
        $this->addIndexSafely('picas', 'customer', 'idx_picas_customer');
        $this->addIndexSafely('picas', ['pfmea_id', 'dfmea_id', 'qcpc_id'], 'idx_picas_doc_refs');
        $this->addIndexSafely('picas', ['pfmea_id', 'approval_status', 'pfmea_pic_id'], 'idx_picas_pfmea_lookup');
        $this->addIndexSafely('picas', ['dfmea_id', 'approval_status'], 'idx_picas_dfmea_lookup');

        // 2. DFMEA Headers table
        $this->addIndexSafely('dfmea_headers', 'document_number', 'idx_dfmea_headers_doc_num');
        $this->addIndexSafely('dfmea_headers', 'approval_status', 'idx_dfmea_headers_approval_status');
        $this->addIndexSafely('dfmea_headers', 'part_number', 'idx_dfmea_headers_part_number');
        $this->addIndexSafely('dfmea_headers', 'status', 'idx_dfmea_headers_status');
        $this->addIndexSafely('dfmea_headers', 'publish_date', 'idx_dfmea_headers_publish_date');
        $this->addIndexSafely('dfmea_headers', 'created_at', 'idx_dfmea_headers_created_at');

        // 3. PFMEA Header table
        $this->addIndexSafely('pfmea_header', 'pfmea_number', 'idx_pfmea_header_pfmea_num');
        $this->addIndexSafely('pfmea_header', 'approval_status', 'idx_pfmea_header_approval_status');
        $this->addIndexSafely('pfmea_header', 'dfmea_header_id', 'idx_pfmea_header_dfmea_id');
        $this->addIndexSafely('pfmea_header', 'status', 'idx_pfmea_header_status');
        $this->addIndexSafely('pfmea_header', 'pfmea_start', 'idx_pfmea_header_pfmea_start');
        $this->addIndexSafely('pfmea_header', 'created_at', 'idx_pfmea_header_created_at');

        // 4. QCPC Headers table
        $this->addIndexSafely('qcpc_headers', 'document_number', 'idx_qcpc_headers_doc_num');
        $this->addIndexSafely('qcpc_headers', 'approval_status', 'idx_qcpc_headers_approval_status');
        $this->addIndexSafely('qcpc_headers', 'part_number', 'idx_qcpc_headers_part_number');
        $this->addIndexSafely('qcpc_headers', 'status', 'idx_qcpc_headers_status');
        $this->addIndexSafely('qcpc_headers', 'pfmea_header_id', 'idx_qcpc_headers_pfmea_id');
        $this->addIndexSafely('qcpc_headers', 'created_at', 'idx_qcpc_headers_created_at');

        // 5. Users table
        $this->addIndexSafely('users', 'username', 'idx_users_username');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $this->dropIndexSafely('picas', 'idx_picas_nomor_pica');
        $this->dropIndexSafely('picas', 'idx_picas_approval_status');
        $this->dropIndexSafely('picas', 'idx_picas_status_claim');
        $this->dropIndexSafely('picas', 'idx_picas_part_number');
        $this->dropIndexSafely('picas', 'idx_picas_customer');
        $this->dropIndexSafely('picas', 'idx_picas_doc_refs');
        $this->dropIndexSafely('picas', 'idx_picas_pfmea_lookup');
        $this->dropIndexSafely('picas', 'idx_picas_dfmea_lookup');

        $this->dropIndexSafely('dfmea_headers', 'idx_dfmea_headers_doc_num');
        $this->dropIndexSafely('dfmea_headers', 'idx_dfmea_headers_approval_status');
        $this->dropIndexSafely('dfmea_headers', 'idx_dfmea_headers_part_number');
        $this->dropIndexSafely('dfmea_headers', 'idx_dfmea_headers_status');
        $this->dropIndexSafely('dfmea_headers', 'idx_dfmea_headers_publish_date');
        $this->dropIndexSafely('dfmea_headers', 'idx_dfmea_headers_created_at');

        $this->dropIndexSafely('pfmea_header', 'idx_pfmea_header_pfmea_num');
        $this->dropIndexSafely('pfmea_header', 'idx_pfmea_header_approval_status');
        $this->dropIndexSafely('pfmea_header', 'idx_pfmea_header_dfmea_id');
        $this->dropIndexSafely('pfmea_header', 'idx_pfmea_header_status');
        $this->dropIndexSafely('pfmea_header', 'idx_pfmea_header_pfmea_start');
        $this->dropIndexSafely('pfmea_header', 'idx_pfmea_header_created_at');

        $this->dropIndexSafely('qcpc_headers', 'idx_qcpc_headers_doc_num');
        $this->dropIndexSafely('qcpc_headers', 'idx_qcpc_headers_approval_status');
        $this->dropIndexSafely('qcpc_headers', 'idx_qcpc_headers_part_number');
        $this->dropIndexSafely('qcpc_headers', 'idx_qcpc_headers_status');
        $this->dropIndexSafely('qcpc_headers', 'idx_qcpc_headers_pfmea_id');
        $this->dropIndexSafely('qcpc_headers', 'idx_qcpc_headers_created_at');

        $this->dropIndexSafely('users', 'idx_users_username');
    }
}
