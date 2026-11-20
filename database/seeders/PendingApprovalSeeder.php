<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\DfmeaHeader;
use App\Models\DfmeaDetail;
use App\Models\DfmeaApproval;
use App\Models\DfmeaRevisionHistory;
use App\Models\PfmeaHeader;
use App\Models\PfmeaProcess;
use App\Models\PfmeaFailures;
use App\Models\PfmeaApproval;
use App\Models\PfmeaApprovalMaster;
use App\Models\PfmeaRevisionHistory;
use App\Models\QcpcHeader;
use App\Models\QcpcDetail;
use App\Models\QcpcApproval;
use App\Models\QcpcRevisionHistory;
use App\Models\Pica;
use App\Models\PicaDetail;
use App\Models\PicaAction;
use App\Models\PicaFile;
use App\Models\PicaApproval;
use App\Models\PicaApprovalMaster;
use App\Models\Department;

class PendingApprovalSeeder extends Seeder
{
    /**
     * Run the database seeds for documents in Pending Approval status.
     *
     * @return void
     */
    public function run()
    {
        $creator = User::first() ?? User::where('username', 'ajisatu')->first();
        $creatorId = $creator ? $creator->id : 1;

        // Pembuat PFMEA: Mas Hadid (Hadiid Putra Lokananta)
        $hadid = User::where('username', 'hadiid.p')
            ->orWhere('email', 'hadiid.lokananta@astra-juoku.com')
            ->orWhere('name', 'like', '%Hadiid%')
            ->first() ?? $creator;

        // Approver users from DB
        $dedi = User::where('email', 'dedi.saputra@astra-juoku.com')->first() ?? $creator;
        $irfina = User::where('email', 'irfina.febianti@astra-juoku.com')->first() ?? $creator;
        $teguh = User::where('email', 'teguh.tolib@astra-juoku.com')->first() ?? $creator;
        $agung = User::where('email', 'agung.budiyanto@astra-juoku.com')->first() ?? $creator;
        $deptProd = Department::where('name', 'Produksi')->first() ?? Department::first();
        $deptQA   = Department::where('name', 'Quality')->first() ?? Department::skip(1)->first() ?? $deptProd;

        echo "=== SEEDING DOKUMEN PENDING APPROVAL (BERSIH & LENGKAP) ===" . PHP_EOL;

        // =========================================================
        // 1. DFMEA PENDING APPROVAL
        // =========================================================
        $dfmea = DfmeaHeader::updateOrCreate(
            ['document_number' => 'DFMEA/2026/TEST-001'],
            [
                'publish_date'         => date('Y-m-d'),
                'revision'             => '01',
                'revision_description' => 'Draft rilis awal dokumen DFMEA untuk simulasi alur approval email',
                'revision_category'    => 'Engineering change request (internal)',
                'customer_name'        => 'PT Astra Honda Motor',
                'part_name'            => 'Rear Lamp Unit LED Housing Structure',
                'part_number'          => '33700-K0W-N01',
                'model'                => 'K0W / New Vario 160 2026',
                'responsible_engineer' => $creator->name ?? 'Agits Ardiansyah',
                'status'               => 'Waiting Approval',
                'approval_status'      => 'pending',
                'created_by'           => $creatorId,
                'current_step'         => 1,
                'is_completed'         => false,
            ]
        );

        DfmeaDetail::updateOrCreate(
            ['dfmea_header_id' => $dfmea->id, 'item_function' => 'Lens & Body Ultrasonic Seal Joint'],
            [
                'revision'           => '01',
                'requirement'        => 'Kekedapan air IP67 dan sambungan bebas retak rambut',
                'failure_mode'       => 'Micro crack pada sambungan seal perimeter outer lens',
                'potential_effect'   => 'Embun air masuk ke dalam housing lampu saat hujan & cuci steam',
                'severity'           => 6,
                'classification'     => 'Significant',
                'potential_cause'    => 'Suhu injeksi cetakan tidak merata pada gate area',
                'occurrence'         => 3,
                'current_prevention' => 'Pemeriksaan suhu cetakan otomatis standar AJI-STD-02',
                'current_detection'  => '100% Uji kebocoran udara (Air Decay Leak Tester limit 0.5 kPa)',
                'detection'          => 2,
                'rpn'                => 36,
                'recommended_action' => 'Optimasi siklus pendinginan mold pada parameter injeksi',
                'responsibility'     => 'Design Dept / ' . ($creator->name ?? 'Engineer'),
                'target_date'        => date('Y-m-d', strtotime('+7 days')),
                'action_taken'       => '',
            ]
        );

        DfmeaRevisionHistory::updateOrCreate(
            ['dfmea_header_id' => $dfmea->id, 'revision' => '01'],
            [
                'description'   => 'Draft rilis awal dokumen DFMEA untuk simulasi alur approval email',
                'engineer'      => $creator->name ?? 'Engineer',
                'revision_date' => date('Y-m-d'),
                'is_processed'  => false,
            ]
        );

        DfmeaApproval::updateOrCreate(
            ['dfmea_header_id' => $dfmea->id, 'step' => 1],
            [
                'user_id' => $irfina->id,
                'status'  => 'pending',
            ]
        );

        echo "[OK] DFMEA Pending Created: DFMEA/2026/TEST-001 (ID: {$dfmea->id})" . PHP_EOL;

        // =========================================================
        // 2. PFMEA PENDING APPROVAL
        // =========================================================
        $pfmea = PfmeaHeader::updateOrCreate(
            ['pfmea_number' => 'PFMEA/2026/TEST-001'],
            [
                'company_name'           => 'PT Astra Juoku Indonesia',
                'plant_location'         => 'Plant 1 Karawang - Assembly Hall',
                'customer_name'          => 'PT Suzuki Indomobil Motor',
                'model_year'             => 'YFG / All New Ertiga 2026',
                'subject'                => 'Rear Combination Lamp Ultrasonic Welding Assembly Process',
                'pfmea_start'            => date('Y-m-d'),
                'pfmea_revision'         => date('Y-m-d'),
                'revision'               => '01',
                'revision_description'   => 'Dokumen PFMEA rilis awal untuk simulasi email approval berjenjang',
                'revision_category'      => 'new',
                'cross_functional'       => 'QA, PE, ME, Produksi, PPIC',
                'process_responsibility' => $hadid->name ?? 'Hadiid Putra Lokananta',
                'confidentiality_level'  => 'Confidential',
                'status'                 => 'Waiting Approval',
                'approval_status'        => 'pending',
                'created_by'             => $hadid->id,
                'current_step'           => 1,
                'is_completed'           => false,
            ]
        );

        $proc = PfmeaProcess::updateOrCreate(
            ['pfmea_header_id' => $pfmea->id, 'process_item' => 'OP-20'],
            [
                'process_step'        => 'Ultrasonic Welding Housing Sealing',
                'process_work'        => 'Welding Housing Body & Outer Lens Assembly',
                'function_of_process' => 'Menyatukan housing body dan outer lens dengan pengelasan ultrasonik',
                'function_of_product' => 'Memastikan kedap air standar IP67 dan kekuatan rekat mekanis struktural',
                'function_of_work'    => 'Operator meletakkan part pada jig sarang dan menekan tombol double start',
            ]
        );

        PfmeaFailures::updateOrCreate(
            ['pfmea_header_id' => $pfmea->id, 'process_id' => $proc->id],
            [
                'failure_mode'           => 'Hasil pengelasan kurang presisi / bonding gap tidak merata',
                'failure_effect'         => 'Kekuatan rekat lens berkurang & potensi rembes air saat hujan',
                'severity'               => 7,
                'failure_cause'          => 'Tekanan horn alat las kendor 0.2 bar akibat seal pneumatik',
                'current_prevention'     => 'SOP Setting Tekanan Horn AJI-SOP-ME-04',
                'occurrence'             => 3,
                'current_detection'      => 'Inspeksi visual 100% dan Jig Height Gauge Check',
                'detection'              => 3,
                'pfmea_ap'               => 'M',
                'special_characteristics'=> 'Critical',
                'pfmea_rank'             => 'A',
                'prevention_action'      => 'Pemasangan sensor tekanan digital terkunci password',
                'detection_action'       => 'Pemeriksaan real-time kurva energi ultrasonik',
                'responsible_person'     => $hadid->name ?? 'Hadiid Putra Lokananta',
                'target_completion'      => date('Y-m-d', strtotime('+10 days')),
                'status'                 => 'Open',
            ]
        );

        PfmeaRevisionHistory::updateOrCreate(
            ['pfmea_header_id' => $pfmea->id, 'revision' => '01'],
            [
                'description'   => 'Dokumen PFMEA rilis awal untuk simulasi email approval berjenjang',
                'engineer'      => $hadid->name ?? 'Hadiid Putra Lokananta',
                'revision_date' => date('Y-m-d'),
                'is_processed'  => false,
            ]
        );

        // Initialize 6 sequential approval steps from PfmeaApprovalMaster
        \App\Http\Controllers\PfmeaController::initApprovals($pfmea);

        echo "[OK] PFMEA Pending Created: PFMEA/2026/TEST-001 (ID: {$pfmea->id})" . PHP_EOL;

        // =========================================================
        // 3. QCPC PENDING APPROVAL
        // =========================================================
        $qcpc = QcpcHeader::updateOrCreate(
            ['document_number' => 'QCPC/2026/TEST-001'],
            [
                'customer_name'        => 'PT Toyota Motor Manufacturing Indonesia',
                'part_name'            => 'Fog Lamp Assembly Lens & Body Unit Quality Chart',
                'part_number'          => '81210-0K030',
                'model'                => 'D74A / All New Yaris Cross 2026',
                'line'                 => 'Assy Line 2',
                'page'                 => '1 of 1',
                'publish_date'         => date('Y-m-d'),
                'revision'             => 'No Rev',
                'revision_category'    => 'new',
                'revision_description' => 'Dokumen rilis awal (Original Release)',
                'status'               => 'Waiting Approval',
                'approval_status'      => 'pending',
                'created_by'           => $creatorId,
                'current_step'         => 1,
                'is_completed'         => false,
            ]
        );

        QcpcDetail::updateOrCreate(
            ['qcpc_header_id' => $qcpc->id, 'process_flow' => 'OP-10'],
            [
                'process_name'        => 'Injeksi Plastic Base Housing',
                'best_condition'      => 'Barrel Temp: 230°C, Injection Pressure: 120 bar, Cooling Time: 25s',
                'source'              => 'DFMEA / Drawing Mold AJI-MLD-01',
                'failure_mode'        => 'Dimensi Ketinggian Locking Snap tidak presisi / short mold',
                'facility'            => 'Mesin Injeksi Sumitomo 350T',
                'equipment'           => 'Mold Dual Cavity Housing LH/RH',
                'parameter_check'     => 'Ketinggian snap-fit hook & kerataan permukaan dudukan lens',
                'standard'            => '12.5 +/- 0.1 mm, Flatness <= 0.2 mm',
                'tools'               => 'Digital Vernier Caliper Mitutoyo & Dial Indicator',
                'method'              => 'Pengukuran sampling 3 titik pada part hasil injeksi',
                'pic'                 => 'QC Inspector & Operator Injeksi',
                'frequency'           => '5 pcs per awal shift & pergantian lot material',
                'document'            => 'IK-QC-INJ-01',
                'recording_process'   => 'Lembar Checksheet QC Patrol Injeksi',
                'improvement_process' => 'Penyesuaian profil holding pressure & kalibrasi sensor thermocouple',
            ]
        );

        QcpcRevisionHistory::updateOrCreate(
            ['qcpc_header_id' => $qcpc->id, 'revision' => 'No Rev'],
            [
                'description'       => 'Dokumen rilis awal (Original Release)',
                'revision_category' => 'new',
                'engineer'          => $creator->name ?? 'QC Engineer',
                'revision_date'     => date('Y-m-d'),
                'is_processed'      => true,
            ]
        );

        QcpcApproval::updateOrCreate(
            ['qcpc_header_id' => $qcpc->id, 'step' => 1],
            [
                'user_id' => $teguh->id,
                'status'  => 'pending',
            ]
        );

        QcpcApproval::updateOrCreate(
            ['qcpc_header_id' => $qcpc->id, 'step' => 2],
            [
                'user_id' => $agung->id,
                'status'  => 'pending',
            ]
        );

        echo "[OK] QCPC Pending Created: QCPC/2026/TEST-001 (ID: {$qcpc->id})" . PHP_EOL;

        // =========================================================
        // 4. PICA PENDING APPROVAL
        // =========================================================
        if (!file_exists(public_path('action_evidence'))) {
            mkdir(public_path('action_evidence'), 0777, true);
        }
        $dummyTempFile = public_path('action_evidence/sample_temp_evidence.txt');
        if (!file_exists($dummyTempFile)) {
            file_put_contents($dummyTempFile, 'Sample Evidence File for Temporary Action');
        }
        $dummyPermFile = public_path('action_evidence/sample_perm_evidence.txt');
        if (!file_exists($dummyPermFile)) {
            file_put_contents($dummyPermFile, 'Sample Evidence File for Permanent Action');
        }

        $pica = Pica::updateOrCreate(
            ['nomor_pica' => 'PICA/2026/TEST-001'],
            [
                'judul_pica'         => 'Claim Bintik Hitam pada Outer Lens Headlamp LED LH',
                'sheet'              => 'Appearance',
                'customer'           => 'PT Astra Daihatsu Motor',
                'load_number'        => 'LOT-2026-09-T1',
                'group'              => 'Assy Line 1',
                'status_part'        => 'in_progress',
                'status_claim'       => 'official',
                'part_number'        => '81150-BZ550',
                'part_name'          => 'Headlamp Assembly LED LH',
                'model'              => 'D60B / All New Xenia 2026',
                'qty_defect'         => 5,
                'class_problem'      => 'Major',
                'location'           => 'Plant 1 Karawang - Assembly Hall',
                'problem_definition' => 'Terdeteksi bintik hitam (black spot) ukuran 0.3 mm pada outer lens polycarbonate',
                'root_cause'         => 'Residu material resin PC terdegradasi / hangus pada dinding nozzle barrel',
                'temporary_action'   => 'Purging barrel injeksi menggunakan purging compound dan sortasi visual 100%',
                'permanent_action'   => 'Penggantian screw tip ring nozzle dan instalasi filter udara dryer',
                'notes_entity'       => 'Sample dokumen pending approval untuk simulasi review alur claim',
                'corrective_action'  => 'SOP pembersihan screw barrel setiap pergantian lot material PC',
                'notes_reviewer'     => 'Mohon review tindakan perbaikan dari unit Quality',
                'document_type'      => json_encode(['PFMEA', 'QCPC']),
                'need_support_team'  => json_encode([
                    'temporary' => [['dept_id' => $deptProd?->id, 'dept_name' => $deptProd?->name ?? 'Produksi']],
                    'permanent' => [['dept_id' => $deptQA?->id, 'dept_name' => $deptQA?->name ?? 'Quality']]
                ]),
                'approval_status'    => 'in_progress',
            ]
        );

        PicaDetail::updateOrCreate(
            ['pica_id' => $pica->id, 'type' => 'why_occurs'],
            [
                'category' => 'Material',
                'why1'     => 'Resin PC mengalami degradasi termal akibat pemanasan lokal berlebih di nozzle',
                'why2'     => 'Heater band nomor 1 nozzle aus menyebabkan hotspot suhu > 310°C',
            ]
        );

        PicaDetail::updateOrCreate(
            ['pica_id' => $pica->id, 'type' => 'why_flow_out'],
            [
                'category' => 'Method',
                'why1'     => 'Bintik hitam sangat halus terlewat saat inspeksi visual tanpa meja kontras',
            ]
        );

        PicaDetail::updateOrCreate(
            ['pica_id' => $pica->id, 'type' => 'countermeasure_occurs'],
            [
                'description'  => 'Pembersihan purging ulang barrel dan sortasi visual 100% dengan background hitam kontras',
                'pic'          => $creator->name ?? 'QA Inspector',
                'pic_user_id'  => $creatorId,
                'due_date'     => date('Y-m-d', strtotime('+7 days')),
                'status'       => 'Open',
                'admin_action' => 'Approved',
            ]
        );

        PicaAction::updateOrCreate(
            ['pica_id' => $pica->id, 'action_type' => 'temporary'],
            [
                'description'    => 'Sorting 100% pada lot pengiriman saat ini',
                'dept_head_name' => 'Dept Head Produksi',
                'spv_name'       => 'SPV Produksi',
                'order_column'   => 0,
            ]
        );

        PicaAction::updateOrCreate(
            ['pica_id' => $pica->id, 'action_type' => 'permanent'],
            [
                'description'    => 'Penggantian screw tip dan instalasi filter udara dryer',
                'dept_head_name' => 'Dept Head Quality',
                'spv_name'       => 'SPV Quality',
                'order_column'   => 0,
            ]
        );

        PicaFile::firstOrCreate(['pica_id' => $pica->id, 'file_type' => 'temporary_action'], ['file_path' => 'action_evidence/sample_temp_evidence.txt']);
        PicaFile::firstOrCreate(['pica_id' => $pica->id, 'file_type' => 'permanent_action'], ['file_path' => 'action_evidence/sample_perm_evidence.txt']);

        $picaMaster1 = PicaApprovalMaster::where('order', 1)->first()
            ?? PicaApprovalMaster::create(['order' => 1, 'user_id' => $teguh->id, 'label' => 'Approval 1 - Check']);

        PicaApproval::updateOrCreate(
            ['pica_id' => $pica->id, 'pica_approval_master_id' => $picaMaster1->id],
            [
                'order'   => 1,
                'user_id' => $picaMaster1->user_id,
                'status'  => 'pending',
            ]
        );

        echo "[OK] PICA Pending Created: PICA/2026/TEST-001 (ID: {$pica->id})" . PHP_EOL;

        // =========================================================
        // 5. DISPATCH SEQUENTIAL INITIAL EMAIL (DFMEA STEP 1)
        // =========================================================
        echo PHP_EOL . "=== SENDING INITIAL APPROVAL EMAIL (DFMEA STEP 1) TO MAILPIT ===" . PHP_EOL;
        
        try {
            if ($irfina && $irfina->email) {
                \Illuminate\Support\Facades\Mail::to($irfina->email)->send(new \App\Mail\DfmeaApprovalNotification($dfmea, $irfina));
                echo "[EMAIL SENT] Step 1: DFMEA Approval Email -> {$irfina->name} ({$irfina->email})" . PHP_EOL;
            }
        } catch (\Exception $e) {
            echo "[EMAIL ERROR] " . $e->getMessage() . PHP_EOL;
        }

        echo "=== SEEDING COMPLETED SUCCESSFULLY ===" . PHP_EOL;
    }
}
