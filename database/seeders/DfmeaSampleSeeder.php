<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DfmeaHeader;
use App\Models\DfmeaDetail;
use App\Models\DfmeaApproval;
use App\Models\DfmeaRevisionHistory;
use App\Models\User;
use App\Constants\ApprovalStatus;
use App\Services\Dfmea\DfmeaService;

class DfmeaSampleSeeder extends Seeder
{
    /**
     * Run database seeds to create 3 sample DFMEAs with 10 detail rows in primary document.
     */
    public function run()
    {
        $year = date('Y');

        // Resolve Creator (Design Engineer / Fallback)
        $creator = User::where('username', 'andreas.a')
            ->orWhere('email', 'like', '%andreas%')
            ->orWhere('name', 'like', '%Andreas%')
            ->first() ?? User::where('username', 'ridwan.m')->first() ?? User::first();
        $creatorId = $creator?->id ?? 1;

        // Approver Step 1: Checker (M. Ridwan / SPV R&D Product Engineering)
        $checker = User::where('username', 'ridwan.m')
            ->orWhere('dept_id', 3)->where('position_id', 3)
            ->first() ?? $creator;

        // Approver Step 2: Final Approval (Antony / Dept Head)
        $deptHead = User::where('username', 'antony')
            ->orWhere('dept_id', 3)->where('position_id', 2)
            ->first() ?? User::skip(1)->first() ?? $creator;

        // Clean up previous sample documents if they exist
        $existingDfmeas = DfmeaHeader::all();
        foreach ($existingDfmeas as $existing) {
            $existing->details()->delete();
            $existing->revisionHistories()->delete();
            $existing->approvals()->delete();
            $existing->delete();
        }

        // Unlink PFMEA references to avoid foreign key errors
        \App\Models\PfmeaHeader::query()->update(['dfmea_header_id' => null]);

        $docTitles = [
            1 => [
                'part_name' => 'Rear Combination Lamp RH',
                'part_no'   => 'PRT-RCL-001',
                'model'     => 'Platform-A (Sedan 1.5L)',
                'cust'      => 'OEM Customer Alpha',
            ],
            2 => [
                'part_name' => 'Headlamp Assembly LH',
                'part_no'   => 'PRT-HDL-002',
                'model'     => 'Platform-B (SUV 2.0L)',
                'cust'      => 'OEM Customer Beta',
            ],
            3 => [
                'part_name' => 'Side Marker Lamp',
                'part_no'   => 'PRT-SML-003',
                'model'     => 'Platform-A (Sedan 1.5L)',
                'cust'      => 'OEM Customer Alpha',
            ],
        ];

        // 10 Detailed Rows for Document 1
        $doc1Details = [
            1 => [
                'item_function'      => 'Housing & Lens Ultrasonic Welding Joint Sealing',
                'requirement'        => 'Water ingress protection standard IP67 & hermetic seal',
                'failure_mode'       => 'Micro bonding gap sepanjang garis las ultrasonic perimeter housing',
                'potential_effect'   => 'Kebocoran air saat hujan sehingga lens berembun & degradasi sirkuit LED',
                'severity'           => 7,
                'classification'     => 'Critical',
                'potential_cause'    => 'Fluktuasi amplitudo ultrasonic horn selama siklus pengelasan berlangsung',
                'occurrence'         => 2,
                'current_prevention' => 'Desain geometri rib energy director standar per STD-ENG-04',
                'current_detection'  => '100% Air Leak Decay Test (limit 0.5 kPa/10s) & verifikasi burst pressure',
                'detection'          => 2,
                'recommended_action' => 'Kunci parameter recipe welding generator ultrasonic dengan password control',
                'responsibility'     => 'Design Dept / ' . ($creator?->name ?? 'Engineer'),
                'target_date'        => date('Y-m-d', strtotime('-15 days')),
                'action_taken'       => 'Recipe welding terkunci dan tervalidasi pada jig fixture prototype',
                'severity_after'     => 7, 'occurrence_after' => 1, 'detection_after' => 2,
            ],
            2 => [
                'item_function'      => 'Vehicle Body Snap-Fit Mounting Boss Structure',
                'requirement'        => 'Mounting retention pull-off force > 150 N tanpa keretakan struktural',
                'failure_mode'       => 'Snap-fit hook mengalami retak lelah (fatigue crack) akibat vibrasi kendaraan',
                'potential_effect'   => 'Dudukan lampu longgar menimbulkan bunyi rattle & deviasi arah cahaya',
                'severity'           => 6,
                'classification'     => 'Major',
                'potential_cause'    => 'Konsentrasi tegangan pada radius sudut dalam snap-fit root R < 0.5 mm',
                'occurrence'         => 2,
                'current_prevention' => 'Spesifikasi fillet radius R1.2 mm pada gambar CAD mold drawing',
                'current_detection'  => 'CMM optical 3D scan & uji ketahanan getar 50G vibration bench test',
                'detection'          => 2,
                'recommended_action' => 'Analisis CAE Moldflow stress concentration & 100-hour shaker endurance test',
                'responsibility'     => 'Design Dept / ' . ($creator?->name ?? 'Engineer'),
                'target_date'        => date('Y-m-d', strtotime('-15 days')),
                'action_taken'       => 'Uji CAE drop & vibration test selesai tanpa ditemukan keretakan',
                'severity_after'     => 6, 'occurrence_after' => 1, 'detection_after' => 2,
            ],
            3 => [
                'item_function'      => 'LED PCB Aluminum Heat Sink Thermal Dissipation',
                'requirement'        => 'Suhu junction LED Tj < 105°C pada suhu ambient 85°C',
                'failure_mode'       => 'Thermal interface pad mengelupas menyebabkan panas berlebih',
                'potential_effect'   => 'Penurunan intensitas cahaya (luminous flux drop) & umur pakai LED memendek',
                'severity'           => 8,
                'classification'     => 'Critical',
                'potential_cause'    => 'Permukaan mounting heat sink melengkung melebihi toleransi kerataan 0.1 mm',
                'occurrence'         => 2,
                'current_prevention' => 'Penambahan rib penegar pada base plate die-cast aluminum heat sink',
                'current_detection'  => 'Thermal imaging thermography camera test & thermal shock -40°C ~ +105°C',
                'detection'          => 2,
                'recommended_action' => 'Ganti thermal pad dengan thermal paste dispensing terotomatisasi',
                'responsibility'     => 'Design Dept / ' . ($creator?->name ?? 'Engineer'),
                'target_date'        => date('Y-m-d', strtotime('-12 days')),
                'action_taken'       => 'Thermal grease dispensing diterapkan dan lolos uji thermal shock 300 siklus',
                'severity_after'     => 8, 'occurrence_after' => 1, 'detection_after' => 2,
            ],
            4 => [
                'item_function'      => 'Outer Lens Polycarbonate Hard-Coating Anti-Scratch',
                'requirement'        => 'Ketahanan gores pensil hardness >= 2H dan transparansi > 88%',
                'failure_mode'       => 'Lapisan coating retak rambut (crazing) setelah terpapar sinar UV',
                'potential_effect'   => 'Lensa buram, berkabut, dan estetika lampu depan menurun',
                'severity'           => 6,
                'classification'     => 'Minor',
                'potential_cause'    => 'Ketebalan coating hardcoat tidak seragam (< 3 mikron di area lengkungan)',
                'occurrence'         => 3,
                'current_prevention' => 'Desain geometri draft angle lensa dioptimalkan untuk aliran spray coating',
                'current_detection'  => 'Uji weathering Xenon Arc 1000 jam & uji ketebalan eddy current',
                'detection'          => 3,
                'recommended_action' => 'Gunakan robot 6-axis spray coating dengan trajectory terkontrol',
                'responsibility'     => 'Design Dept / ' . ($creator?->name ?? 'Engineer'),
                'target_date'        => date('Y-m-d', strtotime('-10 days')),
                'action_taken'       => 'Validasi spray robotik menunjukkan ketebalan seragam 4-6 mikron',
                'severity_after'     => 6, 'occurrence_after' => 1, 'detection_after' => 2,
            ],
            5 => [
                'item_function'      => 'Breather Vent Waterproof Breathable Membrane',
                'requirement'        => 'Airflow permeabilitas >= 15 ml/menit pada 7 kPa, water entry pressure > 30 kPa',
                'failure_mode'       => 'Membran breather tersumbat atau robek saat pemasangan cap',
                'potential_effect'   => 'Tekanan udara di dalam lampu tidak seimbang menimbulkan kondensasi embun berat',
                'severity'           => 7,
                'classification'     => 'Critical',
                'potential_cause'    => 'Dimensi press-fit cap terlalu sempit sehingga menusuk filter membran PTFE',
                'occurrence'         => 2,
                'current_prevention' => 'Desain proteksi dinding pelindung (baffle rib) di sekeliling lubang vent',
                'current_detection'  => 'Uji perendaman air panas-dingin (hot water dip test) & leak rate',
                'detection'          => 2,
                'recommended_action' => 'Gunakan tipe pre-assembled ultrasonic weld vent cap terintegrasi',
                'responsibility'     => 'Design Dept / ' . ($creator?->name ?? 'Engineer'),
                'target_date'        => date('Y-m-d', strtotime('-10 days')),
                'action_taken'       => 'Vent cap ultrasonic pre-welded tervalidasi uji rendam 1 meter selama 24 jam',
                'severity_after'     => 7, 'occurrence_after' => 1, 'detection_after' => 2,
            ],
            6 => [
                'item_function'      => 'Aiming Adjustment Screw & Nut Retention',
                'requirement'        => 'Torsi rotasi baut aiming 0.3 - 0.8 Nm tanpa slip sepanjang 50 putaran',
                'failure_mode'       => 'Drat plastik aiming nut aus (stripped thread) saat proses setel arah sinar',
                'potential_effect'   => 'Sinar lampu tidak bisa disetel, sorotan menyilaukan pengemudi berlawanan arah',
                'severity'           => 7,
                'classification'     => 'Major',
                'potential_cause'    => 'Material nut menggunakan POM non-reinforced tanpa aditif pelumas internal',
                'occurrence'         => 2,
                'current_prevention' => 'Spesifikasi material POM + 10% PTFE lubrication grade pada gambar part',
                'current_detection'  => 'Endurance test aiming rotation 100 siklus dengan torsimeter digital',
                'detection'          => 2,
                'recommended_action' => 'Tambahkan metal insert thread pada aiming nut untuk daya tahan maksimal',
                'responsibility'     => 'Design Dept / ' . ($creator?->name ?? 'Engineer'),
                'target_date'        => date('Y-m-d', strtotime('-8 days')),
                'action_taken'       => 'Material POM + PTFE terbukti stabil pada torsi 0.45 Nm tanpa keausan drat',
                'severity_after'     => 7, 'occurrence_after' => 1, 'detection_after' => 2,
            ],
            7 => [
                'item_function'      => 'Wire Harness Connector Terminal Locking Mechanism',
                'requirement'        => 'Terminal retention force > 80 N dan waterproof seal IP67',
                'failure_mode'       => 'Terminal pin connector terdorong keluar (terminal push-out) saat soket dicolok',
                'potential_effect'   => 'Sirkuit terbuka, lampu sein / senja mati total seketika',
                'severity'           => 8,
                'classification'     => 'Critical',
                'potential_cause'    => 'Dimensi secondary lock hinge terlalu lentur sehingga tidak mengunci lance pin',
                'occurrence'         => 2,
                'current_prevention' => 'Desain Terminal Position Assurance (TPA) lock cover berengsel ganda',
                'current_detection'  => 'Electrical continuity check & uji cabut terminal berkala 100%',
                'detection'          => 2,
                'recommended_action' => 'Ganti housing connector dengan model dual-stage click TPA lock',
                'responsibility'     => 'Design Dept / ' . ($creator?->name ?? 'Engineer'),
                'target_date'        => date('Y-m-d', strtotime('-8 days')),
                'action_taken'       => 'Konektor TPA tipe dual-stage terpasang dan lolos uji push-back 110 N',
                'severity_after'     => 8, 'occurrence_after' => 1, 'detection_after' => 2,
            ],
            8 => [
                'item_function'      => 'Reflector Aluminum Metallizing Reflective Adhesion',
                'requirement'        => 'Reflektivitas cahaya >= 85% dan daya rekat cross-hatch tape test 100%',
                'failure_mode'       => 'Lapisan metallizing mengelupas (flaking) akibat uap panas lampu halogen/LED',
                'potential_effect'   => 'Intensitas cahaya reflektor drop drastis di bawah regulasi SNI / ECE',
                'severity'           => 8,
                'classification'     => 'Critical',
                'potential_cause'    => 'Degasifikasi material base BMC/PC menghasilkan outgassing pada suhu tinggi',
                'occurrence'         => 2,
                'current_prevention' => 'Aplikasi base coat primer anti-outgassing sebelum proses sputtering vacuum',
                'current_detection'  => 'Cross-cut adhesion tape test per ASTM D3359 & heat bake test 150°C/4h',
                'detection'          => 2,
                'recommended_action' => 'Spesifikasi material resin low-volatile grade bersertifikasi otomotif',
                'responsibility'     => 'Design Dept / ' . ($creator?->name ?? 'Engineer'),
                'target_date'        => date('Y-m-d', strtotime('-7 days')),
                'action_taken'       => 'Resin grade low-VOC disetujui, hasil bake test 160°C selama 24 jam bebas flaking',
                'severity_after'     => 8, 'occurrence_after' => 1, 'detection_after' => 2,
            ],
            9 => [
                'item_function'      => 'Internal Bezel Decorative Extension Snap Lock',
                'requirement'        => 'Gap celah extension ke housing <= 0.8 mm dan flushness <= 0.5 mm',
                'failure_mode'       => 'Extension miring dan bergetar menimbulkan suara berisik (buzz/rattle)',
                'potential_effect'   => 'Ketidaksejajaran estetika visual dari luar dan komplain noise konsumen',
                'severity'           => 5,
                'classification'     => 'Minor',
                'potential_cause'    => 'Jarak antar snap lock terlalu renggang (> 180 mm) di sisi horizontal bawah',
                'occurrence'         => 3,
                'current_prevention' => 'Penempatan snap lock setiap jarak maksimal 100 mm pada keliling bezel',
                'current_detection'  => 'Acoustic vibration chamber noise test & CMM gap-flush measurement',
                'detection'          => 2,
                'recommended_action' => 'Tambahkan 2 titik snap lock tambahan di area sudut bawah housing',
                'responsibility'     => 'Design Dept / ' . ($creator?->name ?? 'Engineer'),
                'target_date'        => date('Y-m-d', strtotime('-5 days')),
                'action_taken'       => 'Mold modifikasi penambahan 2 hook selesai, gap stabil 0.4 mm bebas rattle',
                'severity_after'     => 5, 'occurrence_after' => 1, 'detection_after' => 2,
            ],
            10 => [
                'item_function'      => 'Internal Silicone Wiring Insulation & Routing Clip',
                'requirement'        => 'Kabel tahan suhu 150°C dan tidak menyentuh heat sink panas (jarak > 8 mm)',
                'failure_mode'       => 'Insulasi kabel meleleh akibat menempel pada dinding heat sink aluminium',
                'potential_effect'   => 'Korsleting listrik / short circuit internal yang memicu lampu mati dan sekring putus',
                'severity'           => 9,
                'classification'     => 'Critical',
                'potential_cause'    => 'Tidak ada routing clip pemandu kabel di dalam housing kompartemen LED',
                'occurrence'         => 2,
                'current_prevention' => 'Desain guide rib slot penjepit kabel cetak langsung pada dinding housing',
                'current_detection'  => 'Visual inspection jig dengan go/no-go clearance gauge & hipot 500V test',
                'detection'          => 2,
                'recommended_action' => 'Tambahkan 2 cable retainer clip terintegrasi dengan jarak clearance 15 mm',
                'responsibility'     => 'Design Dept / ' . ($creator?->name ?? 'Engineer'),
                'target_date'        => date('Y-m-d', strtotime('-3 days')),
                'action_taken'       => 'Retainer clip terpasang, kabel terkunci dengan clearance 14 mm dari heat sink',
                'severity_after'     => 9, 'occurrence_after' => 1, 'detection_after' => 2,
            ],
        ];

        for ($i = 1; $i <= 3; $i++) {
            $numString = str_pad($i, 3, '0', STR_PAD_LEFT);
            $docNumber = "DFMEA/{$year}/{$numString}";
            $meta = $docTitles[$i];

            // 3 Scenarios: 1 = Approved (Full 10 rows), 2 = Waiting Approval, 3 = Under Revision
            $isApproved = ($i === 1);
            $isWaiting  = ($i === 2);
            $isRevision = ($i === 3);

            $status = $isApproved ? 'Approved' : ($isWaiting ? 'Waiting Approval' : 'Under Revision');
            $approvalStatus = $isApproved ? ApprovalStatus::APPROVED : ($isWaiting ? 'waiting_approval' : 'in_progress');
            $revStr = $isApproved ? 'Rev. 02' : ($isRevision ? 'Rev. 01' : 'No Rev');
            $isCompleted = $isApproved;
            $currentStep = $isApproved ? 2 : 1;

            $masterPart = \App\Models\MasterPart::where('part_number', $meta['part_no'])->first();
            $partName = $masterPart ? $masterPart->part_name : $meta['part_name'];
            $custName = $masterPart?->customer ? $masterPart->customer->name : $meta['cust'];
            $modelName = $masterPart?->model ?: $meta['model'];

            $header = DfmeaHeader::create([
                'document_number'        => $docNumber,
                'publish_date'           => date('Y-m-d', strtotime('-' . (30 - $i * 5) . ' days')),
                'customer_name'          => $custName,
                'part_name'              => $partName,
                'part_number'            => $meta['part_no'],
                'model'                  => $modelName,
                'responsible_engineer'   => $creator?->name ?? 'Design Engineer',
                'revision'               => $revStr,
                'revision_category'      => 'Engineering change request (internal)',
                'revision_description'   => "Optimasi desain spesifikasi teknis part {$partName}",
                'status'                 => $status,
                'approval_status'        => $approvalStatus,
                'created_by'             => $creatorId,
                'current_step'           => $currentStep,
                'is_completed'           => $isCompleted,
            ]);

            // Dokumen 1: Masukkan 10 detail rows lengkap!
            if ($i === 1) {
                foreach ($doc1Details as $row) {
                    $row['dfmea_header_id'] = $header->id;
                    $row['revision'] = $revStr;
                    $row['rpn'] = $row['severity'] * $row['occurrence'] * $row['detection'];
                    $row['rpn_after'] = $row['severity_after'] * $row['occurrence_after'] * $row['detection_after'];
                    DfmeaDetail::create($row);
                }
            } else {
                // Dokumen 2 & 3: Masukkan 2 detail rows realistis
                $row1 = $doc1Details[$i === 2 ? 2 : 3];
                $row1['dfmea_header_id'] = $header->id;
                $row1['revision'] = $revStr;
                $row1['rpn'] = $row1['severity'] * $row1['occurrence'] * $row1['detection'];
                $row1['rpn_after'] = $row1['severity_after'] * $row1['occurrence_after'] * $row1['detection_after'];
                DfmeaDetail::create($row1);

                $row2 = $doc1Details[$i === 2 ? 4 : 5];
                $row2['dfmea_header_id'] = $header->id;
                $row2['revision'] = $revStr;
                $row2['rpn'] = $row2['severity'] * $row2['occurrence'] * $row2['detection'];
                $row2['rpn_after'] = $row2['severity_after'] * $row2['occurrence_after'] * $row2['detection_after'];
                DfmeaDetail::create($row2);
            }

            // Histori Revisi lengkap dengan Snapshots
            if ($isApproved) {
                DfmeaRevisionHistory::create([
                    'dfmea_header_id'   => $header->id,
                    'revision'          => 'No Rev',
                    'description'       => 'Dokumen rilis awal (Original Release)',
                    'revision_category' => 'new',
                    'engineer'          => $creator?->name ?? 'Design Engineer',
                    'revision_date'     => date('Y-m-d', strtotime('-45 days')),
                    'is_processed'      => true,
                    'header_snapshot'   => DfmeaService::buildHeaderSnapshot($header),
                    'details_snapshot'  => DfmeaService::buildDetailsSnapshot($header),
                ]);
                DfmeaRevisionHistory::create([
                    'dfmea_header_id'   => $header->id,
                    'revision'          => 'Rev. 01',
                    'description'       => 'Pembaruan toleransi dan dimensi desain',
                    'revision_category' => 'Engineering change request (internal)',
                    'engineer'          => $creator?->name ?? 'Design Engineer',
                    'revision_date'     => date('Y-m-d', strtotime('-25 days')),
                    'is_processed'      => true,
                    'header_snapshot'   => DfmeaService::buildHeaderSnapshot($header),
                    'details_snapshot'  => DfmeaService::buildDetailsSnapshot($header),
                ]);
                DfmeaRevisionHistory::create([
                    'dfmea_header_id'   => $header->id,
                    'revision'          => 'Rev. 02',
                    'description'       => "Revisi terkini: {$header->revision_description}",
                    'revision_category' => 'Engineering change request (internal)',
                    'engineer'          => $creator?->name ?? 'Design Engineer',
                    'revision_date'     => date('Y-m-d', strtotime('-10 days')),
                    'is_processed'      => true,
                    'header_snapshot'   => DfmeaService::buildHeaderSnapshot($header),
                    'details_snapshot'  => DfmeaService::buildDetailsSnapshot($header),
                ]);
            } elseif ($isRevision) {
                DfmeaRevisionHistory::create([
                    'dfmea_header_id'   => $header->id,
                    'revision'          => 'No Rev',
                    'description'       => 'Dokumen rilis awal (Original Release)',
                    'revision_category' => 'new',
                    'engineer'          => $creator?->name ?? 'Design Engineer',
                    'revision_date'     => date('Y-m-d', strtotime('-30 days')),
                    'is_processed'      => true,
                    'header_snapshot'   => DfmeaService::buildHeaderSnapshot($header),
                    'details_snapshot'  => DfmeaService::buildDetailsSnapshot($header),
                ]);
                DfmeaRevisionHistory::create([
                    'dfmea_header_id'   => $header->id,
                    'revision'          => 'Rev. 01',
                    'description'       => "Revisi sedang diproses: {$header->revision_description}",
                    'revision_category' => 'Engineering change request (internal)',
                    'engineer'          => $creator?->name ?? 'Design Engineer',
                    'revision_date'     => date('Y-m-d', strtotime('-5 days')),
                    'is_processed'      => false,
                    'header_snapshot'   => DfmeaService::buildHeaderSnapshot($header),
                    'details_snapshot'  => DfmeaService::buildDetailsSnapshot($header),
                ]);
            } else {
                // Waiting Approval (No Rev)
                DfmeaRevisionHistory::create([
                    'dfmea_header_id'   => $header->id,
                    'revision'          => 'No Rev',
                    'description'       => 'Dokumen rilis awal (Original Release)',
                    'revision_category' => 'new',
                    'engineer'          => $creator?->name ?? 'Design Engineer',
                    'revision_date'     => date('Y-m-d', strtotime('-5 days')),
                    'is_processed'      => false,
                    'header_snapshot'   => DfmeaService::buildHeaderSnapshot($header),
                    'details_snapshot'  => DfmeaService::buildDetailsSnapshot($header),
                ]);
            }

            // Approvals
            DfmeaApproval::create([
                'dfmea_header_id' => $header->id,
                'user_id'         => $checker->id,
                'step'            => 1,
                'status'          => $isApproved ? ApprovalStatus::APPROVED : ApprovalStatus::PENDING,
                'notes'           => $isApproved ? 'Disetujui (Checker). Sesuai standar.' : null,
                'created_at'      => now()->subDays(10),
                'updated_at'      => now()->subDays(10),
            ]);

            DfmeaApproval::create([
                'dfmea_header_id' => $header->id,
                'user_id'         => $deptHead->id,
                'step'            => 2,
                'status'          => $isApproved ? ApprovalStatus::APPROVED : ApprovalStatus::PENDING,
                'notes'           => $isApproved ? 'Disetujui secara final oleh Dept Head.' : null,
                'created_at'      => now()->subDays(10),
                'updated_at'      => now()->subDays(10),
            ]);
        }

        $this->command->info("3 Sample Dokumen DFMEA berhasil dibuat (Dokumen 1 memiliki 10 baris data tabel lengkap)!");
    }
}
