<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class SanitizeLocalDemoDataSeeder extends Seeder
{
    /**
     * Replacements mapping dictionary
     */
    protected array $dictionary = [
        // Companies & Organizations
        'PT Astra Honda Motor'          => 'OEM Customer Gamma',
        'Astra Honda Motor'             => 'OEM Customer Gamma',
        'PT. Astra Honda Motor'         => 'OEM Customer Gamma',
        'PT.Astra Honda Motor'          => 'OEM Customer Gamma',
        'PT Astra Juoku Indonesia'      => 'PT X',
        'PT. Astra Juoku Indonesia'     => 'PT X',
        'Astra Juoku Indonesia'         => 'PT X',
        'PT Astra Juoku'                => 'PT X',
        'Astra Juoku'                   => 'PT X',
        'Autoplastik'                   => 'PT X',
        'Auto Plastik'                  => 'PT X',
        'PT AJI'                        => 'PT X',
        'PT. AJI'                       => 'PT X',
        'PT.AJI'                        => 'PT X',

        // Specific Person Names & roles
        'Ahmad Fauzi (Process), QA Dept'=> 'PE Engineer, QA Dept',
        'OEMad Fauzi (Process), QA Dept'=> 'PE Engineer, QA Dept',
        'Ahmad Fauzi'                   => 'PE Engineer',
        'OEMad Fauzi'                   => 'PE Engineer',
        'Dedy Sukma Saputra'            => 'Approver QA',
        'Dedy Sukma'                    => 'Approver QA',
        'Dedy'                          => 'Approver QA',
        'Andreas Adhi Purnawan'         => 'Pembuat Dokumen (PE/Design Engineer)',
        'Andreas Adhi'                  => 'Pembuat Dokumen (PE/Design Engineer)',
        'Yohanes Yerusalem Iskandar'    => 'Pembuat Dokumen (PE/Design Engineer)',
        'Yohanes Yerusalem'             => 'Pembuat Dokumen (PE/Design Engineer)',
        'Ghradika Asmara Wrahat Sangka' => 'Pembuat Dokumen (PE/Design Engineer)',
        'Ghradika Asmara'               => 'Pembuat Dokumen (PE/Design Engineer)',
        'Muhammad Ridwan'               => 'Pembuat Dokumen (PE/Design Engineer)',
        'Admin Portal AJI'              => 'Pembuat Dokumen (PE/Design Engineer)',
        'Production Engineering'        => 'Pembuat Dokumen (PE/Design Engineer)',
        'Budi Santoso'                  => 'Pembuat Dokumen (PE/Design Engineer)',
        'Fajar Pratama'                 => 'Pembuat Dokumen (PE/Design Engineer)',
        'Siti Rahmawati'                => 'Pembuat Dokumen (PE/Design Engineer)',

        // Automotive OEM Brands
        'AHM'                           => 'OEM',
        'Honda'                         => 'OEM Customer',
        'Astra'                         => 'OEM Group',
        'Toyota'                        => 'OEM Customer',
        'Daihatsu'                      => 'OEM Customer',
        'Suzuki'                        => 'OEM Customer',
        'Yamaha'                        => 'OEM Customer',
        'Mitsubishi'                    => 'OEM Customer',
        'Nissan'                        => 'OEM Customer',
        'Isuzu'                         => 'OEM Customer',
        'Hino'                          => 'OEM Customer',

        // Domain
        '@astra-juoku.com'              => '@ptx.local',
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dbName = config('database.connections.mysql.database');
        $dbHost = config('database.connections.mysql.host');

        echo "============================================================\n";
        echo "  SANITASI DATA DEMO / LOKAL KE DATA SAMARAN (IDEMPOTENT)  \n";
        echo "============================================================\n";
        echo "Database Aktif: {$dbName} (Host: {$dbHost})\n";

        // Verification safety check: HANYA IZINKAN DATABASE LAPORAN KP (fmea_kp)
        if (!in_array($dbHost, ['127.0.0.1', 'localhost'], true) || $dbName !== 'fmea_kp') {
            throw new RuntimeException("ABORT KEAMANAN: Script seeder data samaran ini HANYA BOLEH dijalankan pada database khusus laporan (fmea_kp @ 127.0.0.1). Database utama 'fmea' DILINDUNGI dan DILARANG diubah! Terdeteksi koneksi: {$dbName} @ {$dbHost}");
        }

        DB::beginTransaction();

        try {
            $stats = [];

            // 1. Sanitize dfmea_headers
            $stats['dfmea_headers'] = $this->sanitizeDfmeaHeaders();

            // 2. Sanitize dfmea_details
            $stats['dfmea_details'] = $this->sanitizeDfmeaDetails();

            // 3. Sanitize dfmea_approvals
            $stats['dfmea_approvals'] = $this->sanitizeDfmeaApprovals();

            // 4. Sanitize dfmea_revision_histories
            $stats['dfmea_revision_histories'] = $this->sanitizeDfmeaRevisionHistories();

            // 5. Sanitize pfmea_header
            $stats['pfmea_header'] = $this->sanitizePfmeaHeader();

            // 6. Sanitize pfmea_process_function
            $stats['pfmea_process_function'] = $this->sanitizePfmeaProcessFunction();

            // 7. Sanitize pfmea_failures
            $stats['pfmea_failures'] = $this->sanitizePfmeaFailures();

            // 8. Sanitize pfmea_approvals
            $stats['pfmea_approvals'] = $this->sanitizePfmeaApprovals();

            // 9. Sanitize pfmea_revision_histories
            $stats['pfmea_revision_histories'] = $this->sanitizePfmeaRevisionHistories();

            // 10. Sanitize qcpc_headers
            $stats['qcpc_headers'] = $this->sanitizeQcpcHeaders();

            // 11. Sanitize qcpc_details
            $stats['qcpc_details'] = $this->sanitizeQcpcDetails();

            // 12. Sanitize qcpc_approvals
            $stats['qcpc_approvals'] = $this->sanitizeQcpcApprovals();

            // 13. Sanitize qcpc_revision_histories
            $stats['qcpc_revision_histories'] = $this->sanitizeQcpcRevisionHistories();

            // 14. Sanitize master tables
            $stats['master_customers'] = $this->sanitizeMasterCustomers();
            $stats['master_parts'] = $this->sanitizeMasterParts();

            // 15. Sanitize users table (emails & names)
            $stats['users'] = $this->sanitizeUsers();

            // 16. Sanitize internal_documents & detail_departement
            $stats['internal_documents'] = $this->sanitizeInternalDocuments();
            $stats['detail_departement'] = $this->sanitizeDetailDepartement();

            DB::commit();

            echo "\n=== RINGKASAN PERUBAHAN PER TABEL ===\n";
            foreach ($stats as $tbl => $count) {
                echo sprintf("  %-28s : %d baris diperbarui\n", $tbl, $count);
            }

            echo "\nSanitasi database berhasil disimpan dalam satu transaksi.\n";

        } catch (\Throwable $e) {
            DB::rollBack();
            echo "ERROR TERJADI, TRANSAKSI DIBATALKAN: " . $e->getMessage() . "\n";
            throw $e;
        }
    }

    protected function sanitizeText(?string $text): ?string
    {
        if ($text === null || $text === '') {
            return $text;
        }

        $res = $text;
        foreach ($this->dictionary as $search => $replace) {
            if ($search === 'AHM') {
                $res = preg_replace('/\bahm\b/i', $replace, $res);
            } else {
                $res = str_ireplace($search, $replace, $res);
            }
        }

        // Catch residual "AJI" word boundary
        $res = preg_replace('/\baji\b/i', 'PT X', $res);
        $res = preg_replace('/aji_/i', 'ptx_', $res);
        $res = preg_replace('/@aji\b/i', '@ptx.local', $res);

        return $res;
    }

    protected function sanitizeJson(?string $json): ?string
    {
        if ($json === null || $json === '' || $json === '[]' || $json === '{}') {
            return $json;
        }

        $data = json_decode($json, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            // If not valid JSON, treat as raw text
            return $this->sanitizeText($json);
        }

        $sanitizedData = $this->sanitizeRecursive($data);
        return json_encode($sanitizedData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    protected function sanitizeRecursive(mixed $item): mixed
    {
        if (is_array($item)) {
            $clean = [];
            foreach ($item as $k => $v) {
                $cleanK = is_string($k) ? $this->sanitizeText($k) : $k;
                $clean[$cleanK] = $this->sanitizeRecursive($v);
            }
            return $clean;
        }

        if (is_string($item)) {
            return $this->sanitizeText($item);
        }

        return $item;
    }

    protected function sanitizeDfmeaHeaders(): int
    {
        $rows = DB::table('dfmea_headers')->get();
        $updated = 0;

        foreach ($rows as $r) {
            $cust = $this->sanitizeText($r->customer_name);
            $part = $this->sanitizeText($r->part_name);
            $pNo = $this->sanitizeText($r->part_number);
            $mod = $this->sanitizeText($r->model);
            $desc = $this->sanitizeText($r->revision_description);
            $respEng = 'Pembuat Dokumen (PE/Design Engineer)';

            // Specific document mappings for consistent demo set
            if ($r->id == 4785) {
                $cust = 'OEM Customer Alpha';
                $part = 'Rear Combination Lamp RH';
                $pNo  = 'PRT-RCL-001';
                $mod  = 'Platform-A (Sedan 1.5L)';
            } elseif ($r->id == 4786) {
                $cust = 'OEM Customer Beta';
                $part = 'Headlamp Assembly LH';
                $pNo  = 'PRT-HDL-002';
                $mod  = 'Platform-B (SUV 2.0L)';
            } elseif ($r->id == 4787) {
                $cust = 'OEM Customer Alpha';
                $part = 'Side Marker Lamp';
                $pNo  = 'PRT-SML-003';
                $mod  = 'Platform-A (Sedan 1.5L)';
            } elseif ($r->id == 4788) {
                $cust = 'OEM Customer Gamma';
                $part = 'Headlamp Reflector & Housing';
                $pNo  = 'PRT-HLR-004';
                $mod  = 'Platform-C (Hatchback 1.2L)';
            }

            DB::table('dfmea_headers')->where('id', $r->id)->update([
                'customer_name'        => $cust,
                'part_name'            => $part,
                'part_number'          => $pNo,
                'model'                => $mod,
                'responsible_engineer' => $respEng,
                'revision_description' => $desc,
            ]);
            $updated++;
        }

        return $updated;
    }

    protected function sanitizeDfmeaDetails(): int
    {
        $rows = DB::table('dfmea_details')->get();
        $updated = 0;

        foreach ($rows as $r) {
            $upd = [
                'item_function'      => $this->sanitizeText($r->item_function),
                'requirement'        => $this->sanitizeText($r->requirement),
                'potential_effect'   => $this->sanitizeText($r->potential_effect),
                'failure_mode'       => $this->sanitizeText($r->failure_mode),
                'potential_cause'    => $this->sanitizeText($r->potential_cause),
                'current_prevention' => $this->sanitizeText($r->current_prevention),
                'current_detection'  => $this->sanitizeText($r->current_detection),
                'recommended_action' => $this->sanitizeText($r->recommended_action),
                'responsibility'     => $this->sanitizeText($r->responsibility),
                'action_taken'       => $this->sanitizeText($r->action_taken),
            ];

            // Normalize responsibility
            if (str_contains(strtolower((string)$upd['responsibility']), 'portal') || str_contains(strtolower((string)$upd['responsibility']), 'admin')) {
                $upd['responsibility'] = 'Pembuat Dokumen (PE/Design Engineer)';
            }

            DB::table('dfmea_details')->where('id', $r->id)->update($upd);
            $updated++;
        }

        return $updated;
    }

    protected function getOrCreateDfmeaApproverUsers(): array
    {
        // 1. Step 1 Checker: Dimas Mahendra (Supervisor R&D)
        $spv = \App\Models\User::firstOrCreate(
            ['username' => 'penyetuju_dfmea1'],
            [
                'name'           => 'Dimas Mahendra',
                'email'          => 'dimas.mahendra.rnd@ptx.local',
                'password'       => 'password123',
                'dept_id'        => 3, // Product Engineering
                'detail_dept_id' => 3, // Seksi RND (Research And Development)
                'position_id'    => 3, // Supervisor
            ]
        );
        $spv->update([
            'name'           => 'Dimas Mahendra',
            'email'          => 'dimas.mahendra.rnd@ptx.local',
            'dept_id'        => 3,
            'detail_dept_id' => 3,
            'position_id'    => 3,
        ]);
        if ($spv->hasRole('request_dfmea')) {
            $spv->removeRole('request_dfmea');
        }
        if (!$spv->hasRole('Supervisor')) {
            $spv->assignRole('Supervisor');
        }

        // 2. Step 2 Final Approval: Bambang Susanto (Dept Head R&D)
        $dept = \App\Models\User::firstOrCreate(
            ['username' => 'penyetuju_dfmea2'],
            [
                'name'           => 'Bambang Susanto',
                'email'          => 'bambang.susanto.rnd@ptx.local',
                'password'       => 'password123',
                'dept_id'        => 3, // Product Engineering
                'detail_dept_id' => 3, // Seksi RND (Research And Development)
                'position_id'    => 2, // Dept Head
            ]
        );
        $dept->update([
            'name'           => 'Bambang Susanto',
            'email'          => 'bambang.susanto.rnd@ptx.local',
            'dept_id'        => 3,
            'detail_dept_id' => 3,
            'position_id'    => 2,
        ]);
        if ($dept->hasRole('request_dfmea')) {
            $dept->removeRole('request_dfmea');
        }
        if (!$dept->hasRole('Department Head')) {
            $dept->assignRole('Department Head');
        }

        return [
            'spv_id'  => $spv->id,
            'dept_id' => $dept->id,
        ];
    }

    protected function sanitizeDfmeaApprovals(): int
    {
        $approvers = $this->getOrCreateDfmeaApproverUsers();
        $spvId = $approvers['spv_id'];
        $deptId = $approvers['dept_id'];

        $rows = DB::table('dfmea_approvals')->get();
        $updated = 0;

        foreach ($rows as $r) {
            $newUserId = $r->user_id;
            // Map step to dedicated DFMEA Product Engineering approvers
            if ($r->step == 1) {
                $newUserId = $spvId;
            } elseif ($r->step >= 2) {
                $newUserId = $deptId;
            }

            DB::table('dfmea_approvals')->where('id', $r->id)->update([
                'notes'   => $this->sanitizeText($r->notes),
                'user_id' => $newUserId,
            ]);
            $updated++;
        }

        return $updated;
    }

    protected function sanitizeDfmeaRevisionHistories(): int
    {
        $rows = DB::table('dfmea_revision_histories')->get();
        $updated = 0;

        foreach ($rows as $r) {
            DB::table('dfmea_revision_histories')->where('id', $r->id)->update([
                'engineer'         => 'Pembuat Dokumen (PE/Design Engineer)',
                'description'      => $this->sanitizeText($r->description),
                'notes'            => $this->sanitizeText($r->notes),
                'header_snapshot'  => $this->sanitizeJson($r->header_snapshot),
                'details_snapshot' => $this->sanitizeJson($r->details_snapshot),
            ]);
            $updated++;
        }

        return $updated;
    }

    protected function sanitizePfmeaHeader(): int
    {
        $rows = DB::table('pfmea_header')->get();
        $updated = 0;

        foreach ($rows as $r) {
            $cust = $this->sanitizeText($r->customer_name);
            $subj = $this->sanitizeText($r->subject);
            $modYr = $this->sanitizeText($r->model_year);
            $desc = $this->sanitizeText($r->revision_description);

            if ($r->id == 4092) {
                $cust  = 'OEM Customer Alpha';
                $subj  = 'Rear Combination Lamp RH (PRT-RCL-001) - Ultrasonic Housing Sealing & Automated Leak Decay Test';
                $modYr = 'Platform-A (Sedan 1.5L)';
            } elseif ($r->id == 4093) {
                $cust  = 'OEM Customer Beta';
                $subj  = 'Headlamp Assembly LH (PRT-HDL-002) - LED Module Screwing, Aiming Calibration & Hard Coating';
                $modYr = 'Platform-B (SUV 2.0L)';
            } elseif ($r->id == 4094) {
                $cust  = 'OEM Customer Alpha';
                $subj  = 'Side Marker Lamp (PRT-SML-003) - Automated Dispensing, Socket Lock & Curing Process';
                $modYr = 'Platform-A (Sedan 1.5L)';
            }

            DB::table('pfmea_header')->where('id', $r->id)->update([
                'customer_name'          => $cust,
                'subject'                => $subj,
                'model_year'             => $modYr,
                'company_name'           => 'PT X',
                'plant_location'         => 'Plant 1 - Assembly Hall',
                'process_responsibility' => 'Pembuat Dokumen (PE/Design Engineer)',
                'cross_functional'       => 'PE, QA, Produksi, ME, PPIC',
                'created_by_user'        => 'Pembuat Dokumen (PE/Design Engineer)',
                'revision_description'   => $desc,
            ]);
            $updated++;
        }

        return $updated;
    }

    protected function sanitizePfmeaProcessFunction(): int
    {
        $rows = DB::table('pfmea_process_function')->get();
        $updated = 0;

        foreach ($rows as $r) {
            DB::table('pfmea_process_function')->where('id', $r->id)->update([
                'process_item'        => $this->sanitizeText($r->process_item),
                'process_step'        => $this->sanitizeText($r->process_step),
                'process_work'        => $this->sanitizeText($r->process_work),
                'function_of_process' => $this->sanitizeText($r->function_of_process),
                'function_of_product' => $this->sanitizeText($r->function_of_product),
                'function_of_work'    => $this->sanitizeText($r->function_of_work),
                'history_change'      => $this->sanitizeText($r->history_change),
            ]);
            $updated++;
        }

        return $updated;
    }

    protected function sanitizePfmeaFailures(): int
    {
        $rows = DB::table('pfmea_failures')->get();
        $updated = 0;

        foreach ($rows as $r) {
            DB::table('pfmea_failures')->where('id', $r->id)->update([
                'failure_mode'       => $this->sanitizeText($r->failure_mode),
                'failure_effect'     => $this->sanitizeText($r->failure_effect),
                'failure_cause'      => $this->sanitizeText($r->failure_cause),
                'current_prevention' => $this->sanitizeText($r->current_prevention),
                'current_detection'  => $this->sanitizeText($r->current_detection),
                'prevention_action'  => $this->sanitizeText($r->prevention_action),
                'detection_action'   => $this->sanitizeText($r->detection_action),
                'action_taken'       => $this->sanitizeText($r->action_taken),
                'responsible_person' => 'Pembuat Dokumen (PE/Design Engineer)',
                'remark'             => $this->sanitizeText($r->remark),
            ]);
            $updated++;
        }

        return $updated;
    }

    protected function sanitizePfmeaApprovals(): int
    {
        $rows = DB::table('pfmea_approvals')->get();
        $updated = 0;

        $approverMap = [
            1 => 15114, // Ahmad Rizki (PE Section Head)
            2 => 15115, // Eko Wahyudi (Produksi Section Head)
            3 => 15116, // Bayu Nugroho (PPIC Section Head)
            4 => 15117, // Doni Prasetyo (QA Section Head)
            5 => 15118, // Irwan Kusuma (PE Section Head)
            6 => 15119, // Agus Wibowo (Dept Head Final)
        ];

        foreach ($rows as $r) {
            $newUserId = $approverMap[$r->step] ?? 15114;
            $cleanNotes = $this->sanitizeText($r->notes);
            if ($cleanNotes && str_contains(strtolower($cleanNotes), 'dedy')) {
                $cleanNotes = 'Disetujui sesuai standar mutu dan spesifikasi teknis.';
            }

            DB::table('pfmea_approvals')->where('id', $r->id)->update([
                'user_id' => $newUserId,
                'notes'   => $cleanNotes,
            ]);
            $updated++;
        }

        return $updated;
    }

    protected function sanitizePfmeaRevisionHistories(): int
    {
        $rows = DB::table('pfmea_revision_histories')->get();
        $updated = 0;

        foreach ($rows as $r) {
            DB::table('pfmea_revision_histories')->where('id', $r->id)->update([
                'engineer'         => 'Pembuat Dokumen (PE/Design Engineer)',
                'description'      => $this->sanitizeText($r->description),
                'notes'            => $this->sanitizeText($r->notes),
                'header_snapshot'  => $this->sanitizeJson($r->header_snapshot),
                'details_snapshot' => $this->sanitizeJson($r->details_snapshot),
            ]);
            $updated++;
        }

        return $updated;
    }

    protected function sanitizeQcpcHeaders(): int
    {
        $rows = DB::table('qcpc_headers')->get();
        $updated = 0;

        foreach ($rows as $r) {
            $cust = $this->sanitizeText($r->customer_name);
            $part = $this->sanitizeText($r->part_name);
            $pNo  = $this->sanitizeText($r->part_number);
            $mod  = $this->sanitizeText($r->model);
            $line = $this->sanitizeText($r->line);
            $desc = $this->sanitizeText($r->revision_description);

            if ($r->id == 4493) {
                $cust = 'OEM Customer Alpha';
                $part = 'Rear Combination Lamp RH';
                $pNo  = 'PRT-RCL-001';
                $mod  = 'Platform-A (Sedan 1.5L)';
                $line = 'Assy Line 2';
            } elseif ($r->id == 4494) {
                $cust = 'OEM Customer Beta';
                $part = 'Headlamp Assembly LH';
                $pNo  = 'PRT-HDL-002';
                $mod  = 'Platform-B (SUV 2.0L)';
                $line = 'Assy Line 1';
            } elseif ($r->id == 4495) {
                $cust = 'OEM Customer Alpha';
                $part = 'Side Marker Lamp';
                $pNo  = 'PRT-SML-003';
                $mod  = 'Platform-A (Sedan 1.5L)';
                $line = 'Assy Line 2';
            }

            DB::table('qcpc_headers')->where('id', $r->id)->update([
                'customer_name'        => $cust,
                'part_name'            => $part,
                'part_number'          => $pNo,
                'model'                => $mod,
                'line'                 => $line,
                'revision_description' => $desc,
            ]);
            $updated++;
        }

        return $updated;
    }

    protected function sanitizeQcpcDetails(): int
    {
        $rows = DB::table('qcpc_details')->get();
        $updated = 0;

        foreach ($rows as $r) {
            DB::table('qcpc_details')->where('id', $r->id)->update([
                'process_name'        => $this->sanitizeText($r->process_name),
                'best_condition'      => $this->sanitizeText($r->best_condition),
                'source'              => $this->sanitizeText($r->source),
                'failure_mode'        => $this->sanitizeText($r->failure_mode),
                'facility'            => $this->sanitizeText($r->facility),
                'equipment'           => $this->sanitizeText($r->equipment),
                'parameter_check'     => $this->sanitizeText($r->parameter_check),
                'standard'            => $this->sanitizeText($r->standard),
                'tools'               => $this->sanitizeText($r->tools),
                'method'              => $this->sanitizeText($r->method),
                'pic'                 => $this->sanitizeText($r->pic),
                'frequency'           => $this->sanitizeText($r->frequency),
                'document'            => $this->sanitizeText($r->document),
                'recording_process'   => $this->sanitizeText($r->recording_process),
                'improvement_process' => $this->sanitizeText($r->improvement_process),
            ]);
            $updated++;
        }

        return $updated;
    }

    protected function sanitizeQcpcApprovals(): int
    {
        $rows = DB::table('qcpc_approvals')->get();
        $updated = 0;

        foreach ($rows as $r) {
            $newUserId = ($r->step == 1) ? 15114 : 15115;
            DB::table('qcpc_approvals')->where('id', $r->id)->update([
                'user_id' => $newUserId,
                'notes'   => $this->sanitizeText($r->notes),
            ]);
            $updated++;
        }

        return $updated;
    }

    protected function sanitizeQcpcRevisionHistories(): int
    {
        $rows = DB::table('qcpc_revision_histories')->get();
        $updated = 0;

        foreach ($rows as $r) {
            DB::table('qcpc_revision_histories')->where('id', $r->id)->update([
                'engineer'         => 'Pembuat Dokumen (PE/Design Engineer)',
                'description'      => $this->sanitizeText($r->description),
                'notes'            => $this->sanitizeText($r->notes),
                'header_snapshot'  => $this->sanitizeJson($r->header_snapshot),
                'details_snapshot' => $this->sanitizeJson($r->details_snapshot),
            ]);
            $updated++;
        }

        return $updated;
    }

    protected function sanitizeMasterCustomers(): int
    {
        $rows = DB::table('master_customers')->get();
        $updated = 0;

        foreach ($rows as $r) {
            $newName = 'OEM Customer Alpha';
            if ($r->id == 744) {
                $newName = 'OEM Customer Beta';
            } elseif ($r->id == 745) {
                $newName = 'OEM Customer Gamma';
            } else {
                $newName = $this->sanitizeText($r->name);
            }

            DB::table('master_customers')->where('id', $r->id)->update([
                'name' => $newName,
            ]);
            $updated++;
        }

        // Ensure OEM Customer Gamma exists
        if (!DB::table('master_customers')->where('name', 'OEM Customer Gamma')->exists()) {
            DB::table('master_customers')->insert([
                'id'          => 745,
                'category_id' => 1,
                'name'        => 'OEM Customer Gamma',
                'is_active'   => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
            $updated++;
        }

        return $updated;
    }

    protected function sanitizeMasterParts(): int
    {
        $rows = DB::table('master_parts')->get();
        $updated = 0;

        foreach ($rows as $r) {
            $pName = $this->sanitizeText($r->part_name);
            $pNo   = $this->sanitizeText($r->part_number);
            $model = $this->sanitizeText($r->model);

            if ($r->id == 3104) {
                $pName = 'Rear Combination Lamp RH';
                $pNo   = 'PRT-RCL-001';
                $model = 'Platform-A (Sedan 1.5L)';
            } elseif ($r->id == 3105) {
                $pName = 'Headlamp Assembly LH';
                $pNo   = 'PRT-HDL-002';
                $model = 'Platform-B (SUV 2.0L)';
            } elseif ($r->id == 3106) {
                $pName = 'Side Marker Lamp';
                $pNo   = 'PRT-SML-003';
                $model = 'Platform-A (Sedan 1.5L)';
            }

            DB::table('master_parts')->where('id', $r->id)->update([
                'part_name'   => $pName,
                'part_number' => $pNo,
                'model'       => $model,
            ]);
            $updated++;
        }

        // Ensure part 4 exists for gamma
        if (!DB::table('master_parts')->where('part_number', 'PRT-HLR-004')->exists()) {
            DB::table('master_parts')->insert([
                'id'          => 3107,
                'customer_id' => 745,
                'part_name'   => 'Headlamp Reflector & Housing',
                'part_number' => 'PRT-HLR-004',
                'model'       => 'Platform-C (Hatchback 1.2L)',
                'line'        => 'Line 1',
                'sku'         => 'SKU-HLR-004',
                'is_active'   => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
            $updated++;
        }

        return $updated;
    }

    protected function sanitizeUsers(): int
    {
        $rows = DB::table('users')->get();
        $updated = 0;

        foreach ($rows as $r) {
            $email = $r->email;
            $name  = $r->name;

            $needsUpdate = false;

            if (str_contains($email, '@astra-juoku.com')) {
                $email = str_replace('@astra-juoku.com', '@ptx.local', $email);
                $needsUpdate = true;
            }

            if (str_contains($name, 'AJI') || str_contains($name, 'Sukma') || str_contains($name, 'Purnawan')) {
                $name = $this->sanitizeText($name);
                $needsUpdate = true;
            }

            if ($needsUpdate) {
                DB::table('users')->where('id', $r->id)->update([
                    'name'  => $name,
                    'email' => $email,
                ]);
                $updated++;
            }
        }

        return $updated;
    }

    protected function sanitizeInternalDocuments(): int
    {
        if (!Schema::hasTable('internal_documents')) {
            return 0;
        }

        $rows = DB::table('internal_documents')->get();
        $updated = 0;

        foreach ($rows as $r) {
            DB::table('internal_documents')->where('id', $r->id)->update([
                'document_number' => $this->sanitizeText($r->document_number),
                'title'           => $this->sanitizeText($r->title),
            ]);
            $updated++;
        }

        return $updated;
    }

    protected function sanitizeDetailDepartement(): int
    {
        if (!Schema::hasTable('detail_departement')) {
            return 0;
        }

        $rows = DB::table('detail_departement')->get();
        $updated = 0;

        foreach ($rows as $r) {
            $upd = [];
            foreach (['email_depthead', 'email_director', 'email_spv', 'email_members'] as $col) {
                if (!empty($r->$col) && str_contains($r->$col, '@astra-juoku.com')) {
                    $upd[$col] = str_replace('@astra-juoku.com', '@ptx.local', $r->$col);
                }
            }

            if (!empty($upd)) {
                DB::table('detail_departement')->where('id', $r->id)->update($upd);
                $updated++;
            }
        }

        return $updated;
    }
}
