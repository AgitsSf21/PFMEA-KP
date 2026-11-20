<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\QcpcHeader;
use App\Models\QcpcDetail;
use App\Models\QcpcRevisionHistory;
use App\Models\QcpcApproval;
use App\Models\User;
use App\Constants\ApprovalStatus;
use App\Services\Qcpc\QcpcService;

class QcpcSampleSeeder extends Seeder
{
    /**
     * Run database seeds to create 3 sample QCPCs with 10 detailed inspection items in Document 1.
     *
     * @return void
     */
    public function run()
    {
        $year = date('Y');

        // Resolve Creator (QC Engineer / Fallback)
        $creator = User::where('username', 'ghradika.n')
            ->orWhere('email', 'like', '%ghradika%')
            ->orWhere('name', 'like', '%Ghradika%')
            ->first() ?? User::where('username', 'andreas.a')->first() ?? User::first();
        $creatorId = $creator?->id ?? 1;
        $creatorName = $creator?->name ?? 'QC Engineer';

        // Resolve Approver Step 1 (Checker)
        $teguh = User::where('username', 'teguh.n')
            ->orWhere('name', 'like', '%Teguh%')
            ->first() ?? $creator;

        // Resolve Approver Step 2 (Final)
        $agung = User::where('username', 'agung.b')
            ->orWhere('name', 'like', '%Agung%')
            ->first() ?? $creator;

        // Clean up previous sample documents if they exist
        $existingQcpcs = QcpcHeader::all();
        foreach ($existingQcpcs as $existing) {
            $existing->details()->delete();
            $existing->revisionHistories()->delete();
            $existing->approvals()->delete();
            $existing->delete();
        }

        // Variasi data untuk 3 Dokumen QCPC disamarkan
        $docMeta = [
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

        // 10 Detailed Inspection Rows untuk Document 1
        $doc1Details = [
            1 => [
                'process_flow'        => 'OP-10',
                'process_name'        => 'Receiving Inspection Raw Material Resin PC & PMMA',
                'best_condition'      => 'Kelembaban resin < 0.02% setelah dehumidifying hopper dryer',
                'source'              => 'Raw Material Specification STD-ENG-01 & Drawing',
                'failure_mode'        => 'Resin lembab memicu silver streak / gelembung udara pada outer lens',
                'facility'            => 'Hopper Dryer Conair D-100 & Storage Silo',
                'equipment'           => 'Moisture Analyzer Karl Fischer / Sartorius MA37',
                'parameter_check'     => 'Kadar air (moisture content) & melt flow index (MFI)',
                'standard'            => 'Kadar air <= 0.02%, MFI 10±1 g/10min',
                'tools'               => 'Moisture Tester Digital & MFI Extrusion Meter',
                'method'              => 'Uji lab sampling 1 bag per batch incoming resin',
                'pic'                 => 'Incoming QC Inspector',
                'frequency'           => '1x per lot incoming material',
                'document'            => 'IK-QC-INCOMING-01',
                'recording_process'   => 'Checksheet Incoming Material & Certificate of Analysis (COA)',
                'improvement_process' => 'Tolak lot resin jika kadar air > 0.02%, re-dry minimal 4 jam',
            ],
            2 => [
                'process_flow'        => 'OP-20',
                'process_name'        => 'Injection Molding Outer Lens & Housing',
                'best_condition'      => 'Suhu mold 85±2°C, clamping force 350 ton, cycle time 45 detik',
                'source'              => 'PFMEA OP-10 & Mold Tooling Drawing',
                'failure_mode'        => 'Sink mark, flow mark, atau short mold pada locking hook',
                'facility'            => 'Mesin Injection Toshiba 350T Electric',
                'equipment'           => 'Mold Temperature Controller Piovan & Take-out Robot',
                'parameter_check'     => 'Tekanan injeksi, suhu barrel, cycle time & dimensi kristal',
                'standard'            => 'Bebas cacat visual (zero flow mark), dimensi hook ±0.1 mm',
                'tools'               => 'Digital Contact Thermometer, Stop Watch, Vernier Caliper',
                'method'              => 'Monitoring parameter controller tiap 2 jam & inspeksi 5 sample',
                'pic'                 => 'Operator Molding / Line Leader',
                'frequency'           => 'Awal shift & setiap 2 jam operasional',
                'document'            => 'IK-PROD-MOLD-04',
                'recording_process'   => 'Checksheet Parameter Molding & Patrol QC Report',
                'improvement_process' => 'Kalibrasi thermocouple heater & penyesuaian holding pressure',
            ],
            3 => [
                'process_flow'        => 'OP-30',
                'process_name'        => 'Outer Lens Hard Coating & UV Curing',
                'best_condition'      => 'Ketebalan coating 4-6 µm seragam, UV energy > 800 mJ/cm²',
                'source'              => 'PFMEA OP-20 & Hard Coat Recipe Spec HC-02',
                'failure_mode'        => 'Hard coat mengelupas (tape test fail), orange peel, atau crazing',
                'facility'            => 'Robot Spray 6-Axis & Conveyor UV Chamber Giardina',
                'equipment'           => 'Coating Thickness Gauge Elcometer & UV Radiometer Puck',
                'parameter_check'     => 'Ketebalan lapisan hard coat, curing energy UV, daya rekat',
                'standard'            => 'Ketebalan: 4-6 µm, Cross-hatch: 100/100 (ASTM D3359), UV > 800 mJ/cm²',
                'tools'               => 'Eddy Current Thickness Tester, Cross-Hatch Cutter, ASTM Tape 3M 600',
                'method'              => 'Uji ketebalan 5 titik per lot & uji cross-cut tape awal/akhir',
                'pic'                 => 'Painting QC Inspector',
                'frequency'           => '1 part per lot produksi (awal & akhir running)',
                'document'            => 'IK-QC-COATING-02',
                'recording_process'   => 'Checksheet Hard Coating & Adhesion Test Log',
                'improvement_process' => 'Adjust spray atomizing pressure & ganti lampu UV jika intensitas drop',
            ],
            4 => [
                'process_flow'        => 'OP-40',
                'process_name'        => 'Vacuum Metallizing Reflector Sputtering',
                'best_condition'      => 'Tekanan vacuum 2x10^-4 mbar, waktu glow discharge 120 detik',
                'source'              => 'PFMEA OP-30 & Vacuum Metallizing Standard',
                'failure_mode'        => 'Lapisan aluminium buram, outgassing blister, atau reflektansi drop',
                'facility'            => 'Sputtering Metallizer Shincron 1200',
                'equipment'           => 'Penning High Vacuum Gauge & Optical Spectrophotometer',
                'parameter_check'     => 'Tingkat kevakuman, ketebalan film aluminium, reflektansi optik',
                'standard'            => 'Vakum: < 2x10^-4 mbar, Reflektansi cahaya: >= 85%',
                'tools'               => 'Digital Vacuum Gauge, Optical Reflectometer, Tape Adhesion',
                'method'              => 'Pengukuran nilai lux pantulan dan cross-hatch tape test per batch',
                'pic'                 => 'Metallizing Operator',
                'frequency'           => '1 part per batch chamber cycle',
                'document'            => 'IK-PROD-METAL-03',
                'recording_process'   => 'Checksheet Metallizing Batch & Adhesion Record',
                'improvement_process' => 'Pembersihan vacuum chamber & ganti filamen tungstan aluminium',
            ],
            5 => [
                'process_flow'        => 'OP-50',
                'process_name'        => 'LED PCB Mounting & Torque Tightening',
                'best_condition'      => 'Aplikasi thermal paste merata, torsi pengencangan 0.85±0.10 Nm',
                'source'              => 'PFMEA OP-40 & Assembly Drawing',
                'failure_mode'        => 'Baut dol (stripped thread), baut longgar (< 0.7 Nm), thermal paste meluber',
                'facility'            => 'Assembly Line Jig Table & Dispenser Thermal Paste',
                'equipment'           => 'Smart Electric Screwdriver Atlas Copco Micro & Digital Torque Gauge',
                'parameter_check'     => 'Torsi pengencangan 3 titik baut, sudut putar, ketebalan pasta',
                'standard'            => 'Torsi: 0.85 ± 0.10 Nm (OK shut-off), thermal grease coverage > 80%',
                'tools'               => 'Digital Torque Meter Cedar DID-4 & Vernier Caliper',
                'method'              => '100% Poka-yoke electric screwdriver auto shut-off & data IoT log',
                'pic'                 => 'Assembly Line Operator',
                'frequency'           => '100% Tiap unit (In-line continuous)',
                'document'            => 'IK-PROD-ASSY-06',
                'recording_process'   => 'Digital Torque IoT Record & Checksheet Perakitan',
                'improvement_process' => 'Kalibrasi electric screwdriver berkala & interlock buzzer jika NG',
            ],
            6 => [
                'process_flow'        => 'OP-60',
                'process_name'        => 'Ultrasonic Welding Housing & Lens',
                'best_condition'      => 'Tekanan pengelasan 0.4 MPa, amplitudo horn 35 µm, collapse depth 1.2 mm',
                'source'              => 'PFMEA OP-60 & Welding Fixture Spec',
                'failure_mode'        => 'Celah micro gap sepanjang sambungan, flash/burr berlebih ke optik',
                'facility'            => 'Ultrasonic Welder Branson 2000X',
                'equipment'           => 'Clamping Anvil Jig, LVDT Displacement Sensor, Wattmeter',
                'parameter_check'     => 'Amplitudo, welding energy (Joule), collapse depth (mm), hold time',
                'standard'            => 'Energy: 1200±50 J, Collapse: 1.2±0.1 mm, Weld time: 0.8±0.1 detik',
                'tools'               => 'LVDT Digital Dial Gauge, Ultrasonic Power Analyzer',
                'method'              => '100% monitoring grafik real-time parameter pengelasan',
                'pic'                 => 'Ultrasonic Operator',
                'frequency'           => '100% Tiap unit pengelasan',
                'document'            => 'IK-PROD-WELD-02',
                'recording_process'   => 'Ultrasonic Welder Data Logger (USB/Network Export)',
                'improvement_process' => 'Interlock mesin otomatis stop jika depth atau energy di luar batas',
            ],
            7 => [
                'process_flow'        => 'OP-70',
                'process_name'        => 'Breather Vent Membrane Cap Insertion',
                'best_condition'      => 'Gaya tekan silinder 40±5 N, stopper mekanis mengunci barbed rib',
                'source'              => 'PFMEA OP-70 & Breather Cap Spec',
                'failure_mode'        => 'Membran tertusuk sobek, cap miring, atau cap kendor mudah lepas',
                'facility'            => 'Pneumatic Press Jig PR-VENT-01',
                'equipment'           => 'Force Sensor Load Cell & Height Stopper Jig',
                'parameter_check'     => 'Gaya tekan (insertion force), kedalaman duduk cap (flushness)',
                'standard'            => 'Force: 35-45 N, Kedalaman masuk: 3.5±0.2 mm, Retention force > 60 N',
                'tools'               => 'Push-Pull Force Gauge Imada & Depth Micrometer',
                'method'              => 'Pemeriksaan visual posisi cap 100% & sampling uji tarik 1 unit/shift',
                'pic'                 => 'Assembly Operator',
                'frequency'           => '100% Visual tiap unit & 1x per shift pull-off test',
                'document'            => 'IK-PROD-VENT-01',
                'recording_process'   => 'Checksheet Harian Perakitan Vent Cap',
                'improvement_process' => 'Setting ulang mechanical stopper dan ganti pneumatic regulator',
            ],
            8 => [
                'process_flow'        => 'OP-80',
                'process_name'        => 'Air Leak Decay Waterproof Testing (100%)',
                'best_condition'      => 'Tekanan uji 15.0 kPa, waktu stabilisasi 5.0 detik, waktu ukur 10.0 detik',
                'source'              => 'PFMEA OP-80 & Quality Standard STD-QC-05 (IP67)',
                'failure_mode'        => 'Pressure drop melebihi ambang batas (kebocoran air/udara)',
                'facility'            => 'Cosmo Air Leak Tester LS-1881',
                'equipment'           => 'Pneumatic Seal Clamping Fixture & Master Leak Calibration Nozzle',
                'parameter_check'     => 'Penurunan tekanan (pressure drop decay) & kekedapan seal silikon',
                'standard'            => 'Pressure drop: <= 0.5 kPa / 10s (Pass), Master NG leak: >= 1.2 kPa',
                'tools'               => 'Digital Differential Pressure Tester Cosmo & Master Leak Piece',
                'method'              => '100% pengujian otomatis dengan barcode scanning serial number',
                'pic'                 => 'Leak Test Operator',
                'frequency'           => '100% Tiap unit perakitan',
                'document'            => 'IK-QC-LEAK-01',
                'recording_process'   => 'Checksheet Air Leak Tester & Database Log Serial Number',
                'improvement_process' => 'Reject part terlempar ke reject box terkunci, evaluasi fixture seal',
            ],
            9 => [
                'process_flow'        => 'OP-90',
                'process_name'        => 'Photometric & Optical Aiming Alignment',
                'best_condition'      => 'Tegangan uji 13.5±0.1 VDC, suhu ruang dark tunnel 25±2°C',
                'source'              => 'PFMEA OP-90 & Regulasi ECE R112 / SNI Automotive',
                'failure_mode'        => 'Cut-off line miring, fokus meleset, atau intensitas lux di bawah regulasi',
                'facility'            => 'Dark Tunnel Optical Booth & Screen Projection Jig',
                'equipment'           => 'CCD Image Processing Camera, High Precision Goniophotometer',
                'parameter_check'     => 'Intensitas hotspot center beam (cd) & sudut cut-off horizontal/vertikal',
                'standard'            => 'Hotspot: >= 25,000 cd, Cut-off horizontal: 0° ± 0.2°, Vertikal: -1.0° ± 0.2°',
                'tools'               => 'Digital Luxmeter Minolta & Automated Screen Recognition Software',
                'method'              => '100% pengujian optical recognition di dalam dark chamber',
                'pic'                 => 'Final Testing QC Inspector',
                'frequency'           => '100% Tiap unit produk',
                'document'            => 'IK-QC-OPTICAL-05',
                'recording_process'   => 'Automated Optical Inspection (AOI) Log System & Checksheet QC',
                'improvement_process' => 'Penyetelan otomatis baut aiming dengan motor servo terkendali',
            ],
            10 => [
                'process_flow'        => 'OP-100',
                'process_name'        => 'Final Visual Inspection & Shipping Packaging',
                'best_condition'      => 'Pencahayaan booth 1500 Lux, ionizer blower menyala, ruang bersih',
                'source'              => 'PFMEA OP-100 & Customer Packaging Manual OEM-SPEC',
                'failure_mode'        => 'Scratch halus, partikel debu di dalam lens, atau label barcode salah',
                'facility'            => 'Inspection Clean Booth Class 10,000 & Packaging Roller Conveyor',
                'equipment'           => 'Illumination Booth 1500 Lux, Ionizer Static Eliminator, Barcode Verifier',
                'parameter_check'     => 'Kebersihan permukaan, kelengkapan part, barcode readability',
                'standard'            => 'Zero defect visual (tanpa goresan & debu), barcode grade A/B',
                'tools'               => '10x Magnifier Glass, Digital Lux Meter, 2D Barcode Scanner Zebra',
                'method'              => '100% inspeksi visual dengan latar belakang putih/hitam & scan verifikasi',
                'pic'                 => 'Final Inspector QC & Packaging Operator',
                'frequency'           => '100% Tiap unit & 100% Tiap karton box shipping',
                'document'            => 'IK-QC-FINAL-01',
                'recording_process'   => 'Checksheet Final Inspection & Shipping Packaging Verification',
                'improvement_process' => 'Ganti sarung tangan microfiber, cetak ulang label barcode tervalidasi',
            ],
        ];

        // Loop 1 to 3 Dokumen
        for ($i = 1; $i <= 3; $i++) {
            $numString = str_pad($i, 3, '0', STR_PAD_LEFT);
            $docNumber = "QCPC/{$year}/{$numString}";
            $meta = $docTitles = $docMeta[$i];

            // 3 Scenarios: 1 = Approved (Full 10 rows), 2 = Waiting Approval, 3 = Under Revision
            $isApproved = ($i === 1);
            $isWaiting  = ($i === 2);
            $isRevision = ($i === 3);

            $status = $isApproved ? 'Approved' : ($isWaiting ? 'Waiting' : 'Under Revision');
            $approvalStatus = $isApproved ? ApprovalStatus::APPROVED : ($isWaiting ? 'waiting_approval' : 'in_progress');
            $currentStep = $isApproved ? 2 : 1;
            $revStr = $isApproved ? 'Rev. 02' : ($isRevision ? 'Rev. 01' : 'No Rev');
            $isCompleted = $isApproved;

            $pfmea = \App\Models\PfmeaHeader::where('pfmea_number', "PFMEA/{$year}/{$numString}")->first();

            $masterPart = \App\Models\MasterPart::where('part_number', $meta['part_no'])->first();
            $partName = $masterPart ? $masterPart->part_name : $meta['part_name'];
            $custName = $masterPart?->customer ? $masterPart->customer->name : $meta['cust'];
            $modelName = $masterPart?->model ?: $meta['model'];

            $header = QcpcHeader::create([
                'document_number'      => $docNumber,
                'pfmea_header_id'      => $pfmea?->id,
                'publish_date'         => date('Y-m-d', strtotime('-' . (30 - $i * 5) . ' days')),
                'page'                 => '1 of 1',
                'customer_name'        => $custName,
                'part_name'            => $partName,
                'part_number'          => $meta['part_no'],
                'model'                => $modelName,
                'line'                 => 'Assy Line ' . (($i % 2) + 1),
                'revision'             => $revStr,
                'revision_category'    => 'new',
                'revision_description' => "Penyesuaian standard uji dan parameter kontrol part {$partName}",
                'status'               => $status,
                'approval_status'      => $approvalStatus,
                'created_by'           => $creatorId,
                'current_step'         => $currentStep,
                'is_completed'         => $isCompleted,
            ]);

            // Dokumen 1: Buat 10 baris detail inspection lengkap!
            if ($i === 1) {
                foreach ($doc1Details as $row) {
                    $row['qcpc_header_id'] = $header->id;
                    QcpcDetail::create($row);
                }
            } else {
                // Dokumen 2 & 3: Buat 2 baris realistis
                $row1 = $doc1Details[$i === 2 ? 2 : 3];
                $row1['qcpc_header_id'] = $header->id;
                QcpcDetail::create($row1);

                $row2 = $doc1Details[$i === 2 ? 4 : 5];
                $row2['qcpc_header_id'] = $header->id;
                QcpcDetail::create($row2);
            }

            // Histori Revisi lengkap dengan Snapshots
            if ($isApproved) {
                QcpcRevisionHistory::create([
                    'qcpc_header_id'    => $header->id,
                    'revision'          => 'No Rev',
                    'description'       => 'Dokumen rilis awal (Original Release)',
                    'revision_category' => 'new',
                    'engineer'          => $creatorName,
                    'revision_date'     => date('Y-m-d', strtotime('-45 days')),
                    'is_processed'      => true,
                    'header_snapshot'   => QcpcService::buildHeaderSnapshot($header),
                    'details_snapshot'  => QcpcService::buildDetailsSnapshot($header),
                ]);

                QcpcRevisionHistory::create([
                    'qcpc_header_id'    => $header->id,
                    'revision'          => 'Rev. 01',
                    'description'       => 'Pembaruan frekuensi checksheet & parameter kontrol',
                    'revision_category' => 'Engineering change request (internal)',
                    'engineer'          => $creatorName,
                    'revision_date'     => date('Y-m-d', strtotime('-25 days')),
                    'is_processed'      => true,
                    'header_snapshot'   => QcpcService::buildHeaderSnapshot($header),
                    'details_snapshot'  => QcpcService::buildDetailsSnapshot($header),
                ]);

                QcpcRevisionHistory::create([
                    'qcpc_header_id'    => $header->id,
                    'revision'          => 'Rev. 02',
                    'description'       => "Revisi terkini: {$header->revision_description}",
                    'revision_category' => 'Engineering change request (internal)',
                    'engineer'          => $creatorName,
                    'revision_date'     => date('Y-m-d', strtotime('-10 days')),
                    'is_processed'      => true,
                    'header_snapshot'   => QcpcService::buildHeaderSnapshot($header),
                    'details_snapshot'  => QcpcService::buildDetailsSnapshot($header),
                ]);
            } elseif ($isRevision) {
                QcpcRevisionHistory::create([
                    'qcpc_header_id'    => $header->id,
                    'revision'          => 'No Rev',
                    'description'       => 'Dokumen rilis awal (Original Release)',
                    'revision_category' => 'new',
                    'engineer'          => $creatorName,
                    'revision_date'     => date('Y-m-d', strtotime('-30 days')),
                    'is_processed'      => true,
                    'header_snapshot'   => QcpcService::buildHeaderSnapshot($header),
                    'details_snapshot'  => QcpcService::buildDetailsSnapshot($header),
                ]);

                QcpcRevisionHistory::create([
                    'qcpc_header_id'    => $header->id,
                    'revision'          => 'Rev. 01',
                    'description'       => "Revisi sedang diproses: {$header->revision_description}",
                    'revision_category' => 'Engineering change request (internal)',
                    'engineer'          => $creatorName,
                    'revision_date'     => date('Y-m-d', strtotime('-5 days')),
                    'is_processed'      => false,
                    'header_snapshot'   => QcpcService::buildHeaderSnapshot($header),
                    'details_snapshot'  => QcpcService::buildDetailsSnapshot($header),
                ]);
            } else {
                // Waiting Approval (No Rev)
                QcpcRevisionHistory::create([
                    'qcpc_header_id'    => $header->id,
                    'revision'          => 'No Rev',
                    'description'       => 'Dokumen rilis awal (Original Release)',
                    'revision_category' => 'new',
                    'engineer'          => $creatorName,
                    'revision_date'     => date('Y-m-d', strtotime('-5 days')),
                    'is_processed'      => false,
                    'header_snapshot'   => QcpcService::buildHeaderSnapshot($header),
                    'details_snapshot'  => QcpcService::buildDetailsSnapshot($header),
                ]);
            }

            // Buat Approvals
            if ($isApproved) {
                QcpcApproval::create([
                    'qcpc_header_id' => $header->id,
                    'user_id'        => $teguh->id,
                    'step'           => 1,
                    'status'         => ApprovalStatus::APPROVED,
                    'notes'          => 'Diperiksa dan disetujui (Checker). Sesuai standar QC.',
                    'created_at'     => now()->subDays(10),
                    'updated_at'     => now()->subDays(10),
                ]);

                QcpcApproval::create([
                    'qcpc_header_id' => $header->id,
                    'user_id'        => $agung->id,
                    'step'           => 2,
                    'status'         => ApprovalStatus::APPROVED,
                    'notes'          => 'Disetujui secara final.',
                    'created_at'     => now()->subDays(10),
                    'updated_at'     => now()->subDays(10),
                ]);
            } else {
                QcpcApproval::create([
                    'qcpc_header_id' => $header->id,
                    'user_id'        => $teguh->id,
                    'step'           => 1,
                    'status'         => 'pending',
                    'notes'          => null,
                ]);

                QcpcApproval::create([
                    'qcpc_header_id' => $header->id,
                    'user_id'        => $agung->id,
                    'step'           => 2,
                    'status'         => 'pending',
                    'notes'          => null,
                ]);
            }
        }

        $this->command->info("3 Sample Dokumen QCPC berhasil dibuat (Dokumen 1 memiliki 10 baris kontrol inspeksi lengkap)!");
    }
}
