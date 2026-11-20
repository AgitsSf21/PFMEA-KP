<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Pica;
use App\Models\PicaDetail;
use App\Models\PicaAction;
use App\Models\PicaFile;
use App\Models\PicaApproval;
use App\Models\PicaApprovalMaster;
use App\Models\Department;

class PicaSampleSeeder extends Seeder
{
    /**
     * Run database seeds to create 5 sample PICAs with varied document and approval statuses.
     *
     * @return void
     */
    public function run()
    {
        $year = date('Y');

        // Ensure approval masters exist
        if (PicaApprovalMaster::count() === 0) {
            (new PicaApprovalMasterSeeder())->run();
        }

        $m1 = PicaApprovalMaster::where('order', 1)->first()?->id;
        $m2 = PicaApprovalMaster::where('order', 2)->first()?->id;
        $m3 = PicaApprovalMaster::where('order', 3)->first()?->id;

        // 1. Resolve Users
        $creator = User::where('username', 'kurniawan.s')
            ->orWhere('username', 'juju.j')
            ->orWhere('name', 'like', '%Kurniawan%')
            ->first() ?? User::first();

        $maulana = User::where('username', 'maulana.a')
            ->orWhere('email', 'maulana.ahve@astra-juoku.com')
            ->orWhere('name', 'like', '%Maulana%')
            ->first() ?? $creator;

        $teguh = User::where('username', 'teguh.n')
            ->orWhere('email', 'teguh.tolib@astra-juoku.com')
            ->orWhere('name', 'like', '%Teguh%')
            ->first() ?? $creator;

        $agung = User::where('username', 'agung.b')
            ->orWhere('email', 'agung.budiyanto@astra-juoku.com')
            ->orWhere('name', 'like', '%Agung%')
            ->first() ?? $creator;

        // 2. Departments
        $deptProd = Department::where('name', 'Produksi')->first() ?? Department::first();
        $deptQA   = Department::where('name', 'Quality')->first() ?? Department::skip(1)->first() ?? $deptProd;

        // Ensure evidence folder & dummy files
        if (!file_exists(public_path('action_evidence'))) {
            mkdir(public_path('action_evidence'), 0777, true);
        }
        $dummyTempFile = public_path('action_evidence/sample_temp_evidence.txt');
        if (!file_exists($dummyTempFile)) {
            file_put_contents($dummyTempFile, 'Sample Evidence File for Temporary Action - Inspection & Sorting Sheet');
        }
        $dummyPermFile = public_path('action_evidence/sample_perm_evidence.txt');
        if (!file_exists($dummyPermFile)) {
            file_put_contents($dummyPermFile, 'Sample Evidence File for Permanent Action - Maintenance & Sensor Calibration Log');
        }

        // Clean up all previous PICA documents
        $allExisting = Pica::all();
        foreach ($allExisting as $existing) {
            $existing->details()->delete();
            $existing->actions()->delete();
            $existing->files()->delete();
            $existing->claimApprovals()->delete();
            $existing->delete();
        }

        // =========================================================================
        // 1. PICA/2026/001: Approved (Fully approved Step 1, 2, 3)
        // =========================================================================
        $p1 = Pica::create([
            'nomor_pica'          => "PICA/{$year}/001",
            'judul_pica'          => 'Crack pada Reflector Assy saat Assembly di Line Customer',
            'sheet'               => 'Function',
            'customer'            => 'OEM Customer Alpha',
            'load_number'         => 'LOT-2026-09-A1',
            'group'               => 'Assy Line 1',
            'status_part'         => 'closed',
            'status_claim'        => 'official',
            'part_number'         => 'PRT-RCL-001',
            'part_name'           => 'Rear Combination Lamp RH',
            'model'               => 'Platform-A (Sedan 1.5L)',
            'qty_defect'          => 3,
            'class_problem'       => 'Critical',
            'location'            => 'Plant 1 - Assembly Hall',
            'problem_definition'  => 'Ditemukan keretakan pada pengait housing reflector kanan saat proses perakitan di line customer.',
            'root_cause'          => 'Parameter temperatur mesin molding berfluktuasi akibat pendingin (chiller) tersumbat kerak.',
            'temporary_action'    => '100% visual inspection dan sorting di area final delivery sebelum dikirim ke customer.',
            'permanent_action'    => 'Pembersihan pipa pendingin chiller secara berkala dan instalasi sensor monitor suhu otomatis.',
            'notes_entity'        => 'Tindakan perbaikan dan pencegahan telah diimplementasikan dan tervalidasi 100%.',
            'corrective_action'   => 'Update SOP parameter pendinginan molding dan jadwal preventive maintenance chiller.',
            'notes_reviewer'      => 'Dokumen dan bukti evidence lengkap. Disetujui secara final.',
            'document_type'       => json_encode(['PFMEA', 'QCPC']),
            'need_support_team'   => json_encode([
                'temporary' => [['dept_id' => $deptProd?->id, 'dept_name' => $deptProd?->name ?? 'Produksi']],
                'permanent' => [['dept_id' => $deptQA?->id, 'dept_name' => $deptQA?->name ?? 'Quality']]
            ]),
            'approval_status'     => 'approved',
        ]);

        PicaDetail::create([
            'pica_id'  => $p1->id,
            'type'     => 'why_occurs',
            'category' => 'Machine',
            'why1'     => 'Temperatur mold terlalu tinggi saat proses injeksi plastik',
            'why2'     => 'Sirkulasi air pendingin chiller tidak lancar',
            'why3'     => 'Endapan kerak menyumbat pipa pendingin',
            'why4'     => 'Jadwal flushing chiller belum rutin dilakukan',
        ]);

        PicaDetail::create([
            'pica_id'  => $p1->id,
            'type'     => 'why_flow_out',
            'category' => 'Method',
            'why1'     => 'Retak rambut (hairline crack) terlewat saat inspeksi visual akhir',
            'why2'     => 'Pencahayaan pada meja check line QC kurang optimal',
        ]);

        PicaDetail::create([
            'pica_id'      => $p1->id,
            'type'         => 'countermeasure_occurs',
            'description'  => 'Instalasi sensor alarm suhu otomatis pada mesin molding',
            'pic'          => $creator?->name ?? 'Kurniawan Sandy',
            'pic_user_id'  => $creator?->id,
            'due_date'     => date('Y-m-d', strtotime('-15 days')),
            'status'       => 'Complete',
            'admin_action' => 'Approved',
        ]);

        PicaDetail::create([
            'pica_id'      => $p1->id,
            'type'         => 'countermeasure_flow_out',
            'description'  => 'Penambahan lampu inspeksi intensitas tinggi (magnifier lamp) di meja QC',
            'pic'          => $creator?->name ?? 'Kurniawan Sandy',
            'pic_user_id'  => $creator?->id,
            'due_date'     => date('Y-m-d', strtotime('-15 days')),
            'status'       => 'Complete',
            'admin_action' => 'Approved',
        ]);

        PicaAction::create([
            'pica_id'        => $p1->id,
            'action_type'    => 'temporary',
            'description'    => 'Sorting 100% pada lot pengiriman saat ini',
            'dept_head_name' => 'Dept Head Produksi',
            'spv_name'       => 'SPV Produksi',
            'order_column'   => 0,
        ]);

        PicaAction::create([
            'pica_id'        => $p1->id,
            'action_type'    => 'permanent',
            'description'    => 'Pembersihan pipa pendingin chiller secara berkala setiap bulan',
            'dept_head_name' => 'Dept Head Quality',
            'spv_name'       => 'SPV Quality',
            'order_column'   => 0,
        ]);

        PicaFile::create(['pica_id' => $p1->id, 'file_path' => 'action_evidence/sample_temp_evidence.txt', 'file_type' => 'temporary_action']);
        PicaFile::create(['pica_id' => $p1->id, 'file_path' => 'action_evidence/sample_perm_evidence.txt', 'file_type' => 'permanent_action']);

        if ($m1) PicaApproval::create(['pica_id' => $p1->id, 'pica_approval_master_id' => $m1, 'user_id' => $maulana?->id ?? 1, 'order' => 1, 'status' => 'approved', 'notes' => 'Diperiksa dan disetujui (Checker).']);
        if ($m2) PicaApproval::create(['pica_id' => $p1->id, 'pica_approval_master_id' => $m2, 'user_id' => $teguh?->id ?? 2, 'order' => 2, 'status' => 'approved', 'notes' => 'Tindakan perbaikan terverifikasi.']);
        if ($m3) PicaApproval::create(['pica_id' => $p1->id, 'pica_approval_master_id' => $m3, 'user_id' => $agung?->id ?? 3, 'order' => 3, 'status' => 'approved', 'notes' => 'Disetujui secara final.']);

        // =========================================================================
        // 2. PICA/2026/002: In Progress (Step 1 Approved, Step 2 Pending)
        // =========================================================================
        $p2 = Pica::create([
            'nomor_pica'          => "PICA/{$year}/002",
            'judul_pica'          => 'Bintik Hitam (Black Spot) pada Outer Lens Headlamp LH',
            'sheet'               => 'Appearance',
            'customer'            => 'OEM Customer Beta',
            'load_number'         => 'LOT-2026-09-B2',
            'group'               => 'Assy Line 2',
            'status_part'         => 'in_progress',
            'status_claim'        => 'official',
            'part_number'         => 'PRT-HDL-002',
            'part_name'           => 'Headlamp Assembly LH',
            'model'               => 'Platform-B (SUV 2.0L)',
            'qty_defect'          => 4,
            'class_problem'       => 'Major',
            'location'            => 'Plant 1 - Clean Room',
            'problem_definition'  => 'Terdeteksi bintik hitam (black spot) ukuran 0.3 mm pada outer lens polycarbonate saat QC final gate.',
            'root_cause'          => 'Residu material resin PC terdegradasi / hangus pada dinding nozzle barrel mesin injeksi.',
            'temporary_action'    => 'Purging barrel injeksi menggunakan purging compound dan sortasi visual 100%.',
            'permanent_action'    => 'Penggantian screw tip ring nozzle dan instalasi filter udara dehumidifier dryer.',
            'notes_entity'        => 'Sedang menunggu approval Step 2 (Section Head QA).',
            'corrective_action'   => 'SOP pembersihan screw barrel setiap pergantian lot material PC.',
            'notes_reviewer'      => 'Mohon lampirkan checksheet hasil purging terbaru.',
            'document_type'       => json_encode(['PFMEA', 'QCPC']),
            'need_support_team'   => json_encode([
                'temporary' => [['dept_id' => $deptProd?->id, 'dept_name' => $deptProd?->name ?? 'Produksi']],
                'permanent' => [['dept_id' => $deptQA?->id, 'dept_name' => $deptQA?->name ?? 'Quality']]
            ]),
            'approval_status'     => 'in_progress',
        ]);

        PicaDetail::create([
            'pica_id'  => $p2->id,
            'type'     => 'why_occurs',
            'category' => 'Material',
            'why1'     => 'Resin PC mengalami degradasi termal akibat pemanasan lokal berlebih di nozzle',
            'why2'     => 'Heater band nomor 1 nozzle aus menyebabkan hotspot suhu > 310°C',
        ]);

        PicaDetail::create([
            'pica_id'  => $p2->id,
            'type'     => 'why_flow_out',
            'category' => 'Method',
            'why1'     => 'Bintik hitam sangat halus tertutup pantulan cahaya reflektor',
        ]);

        PicaDetail::create([
            'pica_id'      => $p2->id,
            'type'         => 'countermeasure_occurs',
            'description'  => 'Penggantian heater band nozzle dan kalibrasi sensor thermocouple',
            'pic'          => $creator?->name ?? 'Kurniawan Sandy',
            'pic_user_id'  => $creator?->id,
            'due_date'     => date('Y-m-d', strtotime('+7 days')),
            'status'       => 'Open',
            'admin_action' => 'Approved',
        ]);

        PicaDetail::create([
            'pica_id'      => $p2->id,
            'type'         => 'countermeasure_flow_out',
            'description'  => 'Inspeksi menggunakan background hitam kontras di ruang gelap',
            'pic'          => $creator?->name ?? 'Kurniawan Sandy',
            'pic_user_id'  => $creator?->id,
            'due_date'     => date('Y-m-d', strtotime('+5 days')),
            'status'       => 'Open',
            'admin_action' => 'Approved',
        ]);

        PicaAction::create([
            'pica_id'        => $p2->id,
            'action_type'    => 'temporary',
            'description'    => 'Purging compound 50 kg dan sortasi 100% lot B2',
            'dept_head_name' => 'Dept Head Produksi',
            'spv_name'       => 'SPV Produksi',
            'order_column'   => 0,
        ]);

        PicaAction::create([
            'pica_id'        => $p2->id,
            'action_type'    => 'permanent',
            'description'    => 'Penggantian screw tip dan instalasi filter udara dryer',
            'dept_head_name' => 'Dept Head Quality',
            'spv_name'       => 'SPV Quality',
            'order_column'   => 0,
        ]);

        PicaFile::create(['pica_id' => $p2->id, 'file_path' => 'action_evidence/sample_temp_evidence.txt', 'file_type' => 'temporary_action']);
        PicaFile::create(['pica_id' => $p2->id, 'file_path' => 'action_evidence/sample_perm_evidence.txt', 'file_type' => 'permanent_action']);

        if ($m1) PicaApproval::create(['pica_id' => $p2->id, 'pica_approval_master_id' => $m1, 'user_id' => $maulana?->id ?? 1, 'order' => 1, 'status' => 'approved', 'notes' => 'Step 1 disetujui.']);
        if ($m2) PicaApproval::create(['pica_id' => $p2->id, 'pica_approval_master_id' => $m2, 'user_id' => $teguh?->id ?? 2, 'order' => 2, 'status' => 'pending']);
        if ($m3) PicaApproval::create(['pica_id' => $p2->id, 'pica_approval_master_id' => $m3, 'user_id' => $agung?->id ?? 3, 'order' => 3, 'status' => 'pending']);

        // =========================================================================
        // 3. PICA/2026/003: Rejected (Step 1 Rejected)
        // =========================================================================
        $p3 = Pica::create([
            'nomor_pica'          => "PICA/{$year}/003",
            'judul_pica'          => 'Micro Scratch pada Permukaan Lens saat Unboxing',
            'sheet'               => 'Appearance',
            'customer'            => 'OEM Customer Alpha',
            'load_number'         => 'LOT-2026-09-C3',
            'group'               => 'Assy Line 1',
            'status_part'         => 'in_progress',
            'status_claim'        => 'official',
            'part_number'         => 'PRT-SML-003',
            'part_name'           => 'Side Marker Lamp',
            'model'               => 'Platform-A (Sedan 1.5L)',
            'qty_defect'          => 2,
            'class_problem'       => 'Major',
            'location'            => 'Plant 1 - Packaging Area',
            'problem_definition'  => 'Ditemukan goresan halus (hairline scratch) pada permukaan luar lensa fog lamp.',
            'root_cause'          => 'Partisi kardus kemasan (divider) bergesekan langsung dengan lensa tanpa protective film.',
            'temporary_action'    => 'Penambahan lembaran polyfoam pembungkus setiap unit lampu.',
            'permanent_action'    => 'Aplikasi masking film pelindung otomatis sebelum masuk proses packaging.',
            'notes_entity'        => 'Draft pengajuan PICA perbaikan kemasan.',
            'corrective_action'   => 'Revisi instruksi kerja packaging IK-LOG-02.',
            'notes_reviewer'      => 'Analisis root cause Why Occurs belum mendalam pada aspek getaran selama transportasi. Mohon diperbaiki.',
            'document_type'       => json_encode(['PFMEA']),
            'need_support_team'   => json_encode([
                'temporary' => [['dept_id' => $deptProd?->id, 'dept_name' => $deptProd?->name ?? 'Produksi']],
                'permanent' => [['dept_id' => $deptQA?->id, 'dept_name' => $deptQA?->name ?? 'Quality']]
            ]),
            'approval_status'     => 'rejected',
        ]);

        PicaDetail::create([
            'pica_id'  => $p3->id,
            'type'     => 'why_occurs',
            'category' => 'Method',
            'why1'     => 'Partisi kardus bergesekan dengan permukaan lensa saat transit pengiriman',
            'why2'     => 'Tidak ada lapisan pelindung film pada lensa',
        ]);

        PicaDetail::create([
            'pica_id'  => $p3->id,
            'type'     => 'why_flow_out',
            'category' => 'Method',
            'why1'     => 'Inspeksi final dilakukan sebelum proses packing kardus',
        ]);

        PicaAction::create([
            'pica_id'        => $p3->id,
            'action_type'    => 'temporary',
            'description'    => 'Penggunaan polyfoam pelindung pada setiap kardus pengiriman',
            'dept_head_name' => 'Dept Head Produksi',
            'spv_name'       => 'SPV Produksi',
            'order_column'   => 0,
        ]);

        PicaAction::create([
            'pica_id'        => $p3->id,
            'action_type'    => 'permanent',
            'description'    => 'Aplikasi protective film otomatis di line sub assembly',
            'dept_head_name' => 'Dept Head Quality',
            'spv_name'       => 'SPV Quality',
            'order_column'   => 0,
        ]);

        PicaFile::create(['pica_id' => $p3->id, 'file_path' => 'action_evidence/sample_temp_evidence.txt', 'file_type' => 'temporary_action']);
        PicaFile::create(['pica_id' => $p3->id, 'file_path' => 'action_evidence/sample_perm_evidence.txt', 'file_type' => 'permanent_action']);

        if ($m1) PicaApproval::create(['pica_id' => $p3->id, 'pica_approval_master_id' => $m1, 'user_id' => $maulana?->id ?? 1, 'order' => 1, 'status' => 'rejected', 'notes' => 'Analisis root cause Why Occurs belum mendalam pada aspek getaran selama transportasi. Mohon diperbaiki.']);
        if ($m2) PicaApproval::create(['pica_id' => $p3->id, 'pica_approval_master_id' => $m2, 'user_id' => $teguh?->id ?? 2, 'order' => 2, 'status' => 'pending']);
        if ($m3) PicaApproval::create(['pica_id' => $p3->id, 'pica_approval_master_id' => $m3, 'user_id' => $agung?->id ?? 3, 'order' => 3, 'status' => 'pending']);

        // =========================================================
        // 4. PICA/2026/004: Waiting Approval / Pending (Step 1 Pending)
        // =========================================================
        $p4 = Pica::create([
            'nomor_pica'          => "PICA/{$year}/004",
            'judul_pica'          => 'Air Decay Leak Failure pada Ultrasonic Sealing Housing Rear Lamp',
            'sheet'               => 'Function',
            'customer'            => 'OEM Customer Beta',
            'load_number'         => 'LOT-2026-09-D4',
            'group'               => 'Assy Line 2',
            'status_part'         => 'in_progress',
            'status_claim'        => 'official',
            'part_number'         => 'PRT-RCL-001',
            'part_name'           => 'Rear Combination Lamp RH',
            'model'               => 'Platform-B (SUV 2.0L)',
            'qty_defect'          => 2,
            'class_problem'       => 'Critical',
            'location'            => 'Plant 1 - Assembly Hall',
            'problem_definition'  => 'Hasil uji kebocoran udara air leak decay tester melebihi batas 0.5 kPa/10s pada sambungan las ultrasonic.',
            'root_cause'          => 'Tekanan clamping jig welding horn drop 0.3 bar akibat seal silinder pneumatik aus.',
            'temporary_action'    => '100% re-testing air leak decay pada seluruh part finished goods di buffer zone.',
            'permanent_action'    => 'Penggantian seal silinder pneumatik dan instalasi digital pressure switch terkunci interlock.',
            'notes_entity'        => 'Dokumen baru diajukan, menunggu review approval Step 1.',
            'corrective_action'   => 'Update checksheet preventif harian tekanan pneumatik jig ultrasonic welding.',
            'notes_reviewer'      => 'Mohon dilakukan verifikasi segera oleh Section Head QA.',
            'document_type'       => json_encode(['PFMEA', 'DFMEA', 'QCPC']),
            'need_support_team'   => json_encode([
                'temporary' => [['dept_id' => $deptProd?->id, 'dept_name' => $deptProd?->name ?? 'Produksi']],
                'permanent' => [['dept_id' => $deptQA?->id, 'dept_name' => $deptQA?->name ?? 'Quality']]
            ]),
            'approval_status'     => 'in_progress',
        ]);

        PicaDetail::create([
            'pica_id'  => $p4->id,
            'type'     => 'why_occurs',
            'category' => 'Machine',
            'why1'     => 'Energi las ultrasonic tidak tersalurkan merata ke seluruh rib sealing perimeter',
            'why2'     => 'Tekanan pencekaman pneumatik berkurang 0.3 bar saat siklus pengelasan',
            'why3'     => 'Kebocoran internal pada seal piston silinder pneumatik jig',
        ]);

        PicaDetail::create([
            'pica_id'  => $p4->id,
            'type'     => 'why_flow_out',
            'category' => 'Machine',
            'why1'     => 'Sensor leak tester mendeteksi anomali pada siklus 100% automated gate',
        ]);

        PicaDetail::create([
            'pica_id'      => $p4->id,
            'type'         => 'countermeasure_occurs',
            'description'  => 'Overhaul silinder pneumatik & pemasangan digital pressure sensor interlock',
            'pic'          => $creator?->name ?? 'Kurniawan Sandy',
            'pic_user_id'  => $creator?->id,
            'due_date'     => date('Y-m-d', strtotime('+7 days')),
            'status'       => 'Open',
            'admin_action' => 'Approved',
        ]);

        PicaDetail::create([
            'pica_id'      => $p4->id,
            'type'         => 'countermeasure_flow_out',
            'description'  => 'Uji kebocoran double check 100% menggunakan water bath immersion',
            'pic'          => $creator?->name ?? 'Kurniawan Sandy',
            'pic_user_id'  => $creator?->id,
            'due_date'     => date('Y-m-d', strtotime('+5 days')),
            'status'       => 'Open',
            'admin_action' => 'Approved',
        ]);

        PicaAction::create([
            'pica_id'        => $p4->id,
            'action_type'    => 'temporary',
            'description'    => '100% Re-test leak decay pada stock buffer finished goods',
            'dept_head_name' => 'Dept Head Produksi',
            'spv_name'       => 'SPV Produksi',
            'order_column'   => 0,
        ]);

        PicaAction::create([
            'pica_id'        => $p4->id,
            'action_type'    => 'permanent',
            'description'    => 'Overhaul silinder jig dan penambahan sensor digital pressure interlock',
            'dept_head_name' => 'Dept Head Quality',
            'spv_name'       => 'SPV Quality',
            'order_column'   => 0,
        ]);

        PicaFile::create(['pica_id' => $p4->id, 'file_path' => 'action_evidence/sample_temp_evidence.txt', 'file_type' => 'temporary_action']);
        PicaFile::create(['pica_id' => $p4->id, 'file_path' => 'action_evidence/sample_perm_evidence.txt', 'file_type' => 'permanent_action']);

        if ($m1) PicaApproval::create(['pica_id' => $p4->id, 'pica_approval_master_id' => $m1, 'user_id' => $maulana?->id ?? 1, 'order' => 1, 'status' => 'pending']);
        if ($m2) PicaApproval::create(['pica_id' => $p4->id, 'pica_approval_master_id' => $m2, 'user_id' => $teguh?->id ?? 2, 'order' => 2, 'status' => 'pending']);
        if ($m3) PicaApproval::create(['pica_id' => $p4->id, 'pica_approval_master_id' => $m3, 'user_id' => $agung?->id ?? 3, 'order' => 3, 'status' => 'pending']);

        // =========================================================
        // 5. PICA/2026/005: Need Revision (Status need_revision)
        // =========================================================
        $p5 = Pica::create([
            'nomor_pica'          => "PICA/{$year}/005",
            'judul_pica'          => 'Flashing Burr pada Perimeter Mounting Boss',
            'sheet'               => 'Appearance',
            'customer'            => 'OEM Customer Alpha',
            'load_number'         => 'LOT-2026-09-E5',
            'group'               => 'Assy Line 1',
            'status_part'         => 'in_progress',
            'status_claim'        => 'official',
            'part_number'         => 'PRT-HDL-002',
            'part_name'           => 'Headlamp Assembly LH',
            'model'               => 'Platform-A (Sedan 1.5L)',
            'qty_defect'          => 6,
            'class_problem'       => 'Major',
            'location'            => 'Plant 1 - Molding Shop',
            'problem_definition'  => 'Ditemukan sisa sirip plastik (flashing burr) setinggi 0.4 mm pada parting line garnish plate.',
            'root_cause'          => 'Clamping force mold mesin injeksi berkurang akibat keausan pada toggle linkage.',
            'temporary_action'    => 'Deburring manual menggunakan trimming knife pada seluruh part lot E5.',
            'permanent_action'    => 'Rekondisi dan leveling toggle link mesin injeksi serta perbaikan parting line mold.',
            'notes_entity'        => 'Dokumen dikembalikan untuk revisi target due date permanent action.',
            'corrective_action'   => 'SOP pengecekan ketinggian burr pada checksheet QC Patrol per 2 jam.',
            'notes_reviewer'      => 'Mohon target waktu penyelesaian permanent action dipercepat dari 30 hari menjadi maksimal 14 hari.',
            'document_type'       => json_encode(['PFMEA', 'QCPC']),
            'need_support_team'   => json_encode([
                'temporary' => [['dept_id' => $deptProd?->id, 'dept_name' => $deptProd?->name ?? 'Produksi']],
                'permanent' => [['dept_id' => $deptQA?->id, 'dept_name' => $deptQA?->name ?? 'Quality']]
            ]),
            'approval_status'     => 'need_revision',
        ]);

        PicaDetail::create([
            'pica_id'  => $p5->id,
            'type'     => 'why_occurs',
            'category' => 'Machine',
            'why1'     => 'Celah parting line mold terbuka 0.08 mm saat fase injeksi tekanan tinggi',
            'why2'     => 'Kekuatan clamping toggle link mesin injeksi mengalami defleksi',
        ]);

        PicaDetail::create([
            'pica_id'  => $p5->id,
            'type'     => 'why_flow_out',
            'category' => 'Method',
            'why1'     => 'Operator fokus pada pengecekan keretakan dan mengabaikan burr tipis di area belakang',
        ]);

        PicaAction::create([
            'pica_id'        => $p5->id,
            'action_type'    => 'temporary',
            'description'    => 'Deburring manual dengan pisau trimming pada seluruh lot E5',
            'dept_head_name' => 'Dept Head Produksi',
            'spv_name'       => 'SPV Produksi',
            'order_column'   => 0,
        ]);

        PicaAction::create([
            'pica_id'        => $p5->id,
            'action_type'    => 'permanent',
            'description'    => 'Leveling toggle link mesin injeksi dan touch-up parting line mold',
            'dept_head_name' => 'Dept Head Quality',
            'spv_name'       => 'SPV Quality',
            'order_column'   => 0,
        ]);

        PicaFile::create(['pica_id' => $p5->id, 'file_path' => 'action_evidence/sample_temp_evidence.txt', 'file_type' => 'temporary_action']);
        PicaFile::create(['pica_id' => $p5->id, 'file_path' => 'action_evidence/sample_perm_evidence.txt', 'file_type' => 'permanent_action']);

        if ($m1) PicaApproval::create(['pica_id' => $p5->id, 'pica_approval_master_id' => $m1, 'user_id' => $maulana?->id ?? 1, 'order' => 1, 'status' => 'pending']);
        if ($m2) PicaApproval::create(['pica_id' => $p5->id, 'pica_approval_master_id' => $m2, 'user_id' => $teguh?->id ?? 2, 'order' => 2, 'status' => 'pending']);
        if ($m3) PicaApproval::create(['pica_id' => $p5->id, 'pica_approval_master_id' => $m3, 'user_id' => $agung?->id ?? 3, 'order' => 3, 'status' => 'pending']);

        $this->command->info("=================================================");
        $this->command->info("5 Sample Dokumen PICA dengan Variasi Status Berhasil Dibuat!");
        $this->command->info("1. PICA/{$year}/001 -> Approved (Full Approved Step 1, 2, 3)");
        $this->command->info("2. PICA/{$year}/002 -> In Progress (Step 1 Approved, Step 2 Pending)");
        $this->command->info("3. PICA/{$year}/003 -> Rejected (Step 1 Rejected)");
        $this->command->info("4. PICA/{$year}/004 -> Waiting Approval / Pending (Step 1 Pending)");
        $this->command->info("5. PICA/{$year}/005 -> Need Revision (Need Revision)");
        $this->command->info("=================================================");
    }
}
