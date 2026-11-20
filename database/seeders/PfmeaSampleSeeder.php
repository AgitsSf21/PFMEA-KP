<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PfmeaHeader;
use App\Models\PfmeaProcess;
use App\Models\PfmeaFailures;
use App\Models\PfmeaRevisionHistory;
use App\Models\PfmeaApproval;
use App\Models\PfmeaApprovalMaster;
use App\Models\User;
use App\Constants\ApprovalStatus;
use App\Services\Pfmea\PfmeaService;

class PfmeaSampleSeeder extends Seeder
{
    /**
     * Run database seeds to create 3 sample PFMEAs with 10 detailed processes & failures in Document 1.
     *
     * @return void
     */
    public function run()
    {
        $year = date('Y');

        // Ensure approval masters exist
        if (PfmeaApprovalMaster::count() === 0) {
            (new PfmeaApprovalMasterSeeder())->run();
        }
        $masters = PfmeaApprovalMaster::orderBy('step')->get();

        // Resolve Creator (Hadiid Putra Lokananta / PE Engineer / Fallback)
        $hadid = User::where('username', 'hadiid.p')
            ->orWhere('email', 'hadiid.lokananta@astra-juoku.com')
            ->orWhere('name', 'like', '%Hadiid%')
            ->first() ?? User::where('username', 'andreas.a')->first() ?? User::first();
        $creatorId = $hadid?->id ?? 1;
        $creatorName = $hadid?->name ?? 'PE Engineer';

        // Unlink qcpc references to avoid foreign key errors
        \App\Models\QcpcHeader::query()->update(['pfmea_header_id' => null]);

        // Clean up all previous PFMEA documents
        $existingPfmeas = PfmeaHeader::all();
        foreach ($existingPfmeas as $existing) {
            $existing->failures()->delete();
            $existing->processes()->delete();
            $existing->revisionHistories()->delete();
            $existing->pfmeaApprovals()->delete();
            $existing->delete();
        }

        // Variasi subjek untuk 3 dokumen disamarkan
        $docMeta = [
            1 => [
                'part_name' => 'Rear Combination Lamp RH',
                'part_no'   => 'PRT-RCL-001',
                'model'     => 'Platform-A (Sedan 1.5L)',
                'cust'      => 'OEM Customer Alpha',
                'process'   => 'Ultrasonic Housing Sealing & Automated Leak Decay Test',
            ],
            2 => [
                'part_name' => 'Headlamp Assembly LH',
                'part_no'   => 'PRT-HDL-002',
                'model'     => 'Platform-B (SUV 2.0L)',
                'cust'      => 'OEM Customer Beta',
                'process'   => 'LED Module Screwing, Aiming Calibration & Hard Coating',
            ],
            3 => [
                'part_name' => 'Side Marker Lamp',
                'part_no'   => 'PRT-SML-003',
                'model'     => 'Platform-A (Sedan 1.5L)',
                'cust'      => 'OEM Customer Alpha',
                'process'   => 'Automated Dispensing, Socket Lock & Curing Process',
            ],
        ];

        // 10 Detailed Process & Failure Rows untuk Document 1
        $doc1Rows = [
            1 => [
                'process' => [
                    'process_item'        => 'OP-10',
                    'process_step'        => 'Pemasangan Raw Material Resin Polycarbonate & Molding',
                    'process_work'        => 'Operator memasukkan material resin dan setting parameter injection',
                    'function_of_process' => 'Membentuk housing & outer lens sesuai geometri drawing 3D',
                    'function_of_product' => 'Dimensi presisi dan kekuatan struktur bebas deformasi',
                    'function_of_work'    => 'Clamping force mesin 350 ton menahan cetakan mold tertutup rapat',
                ],
                'failure' => [
                    'failure_mode'           => 'Silver streak / flow mark pada permukaan outer lens',
                    'failure_effect'         => 'Penurunan transmisi cahaya dan estetika lensa luar menurun',
                    'severity'               => 7,
                    'failure_cause'          => 'Kadar air (moisture content) pada resin PC > 0.02% sebelum injeksi',
                    'current_prevention'     => 'Dehumidifying hopper dryer dengan dew point -40°C selama 4 jam',
                    'occurrence'             => 2,
                    'current_detection'      => 'Visual inspection 100% di bawah lampu inspeksi 1500 Lux',
                    'detection'              => 2,
                    'pfmea_ap'               => 'L',
                    'special_characteristics'=> 'Major',
                    'pfmea_rank'             => 'B',
                    'prevention_action'      => 'Sensor moisture analyzer otomatis dengan alarm cut-off',
                    'detection_action'       => 'Kamera AOI (Automated Optical Inspection) pada conveyor output',
                    'responsible_person'     => $creatorName,
                    'target_completion'      => date('Y-m-d', strtotime('-20 days')),
                    'status'                 => 'Closed',
                    'action_taken'           => 'Sensor moisture dan AOI terpasang, zero streak pada lot validasi',
                    'completion_date'        => date('Y-m-d', strtotime('-15 days')),
                    'new_severity'           => 7,
                    'new_occurrence'         => 1,
                    'new_detection'          => 2,
                    'pfmea_ap_optimization'  => 'L',
                ],
            ],
            2 => [
                'process' => [
                    'process_item'        => 'OP-20',
                    'process_step'        => 'Aplikasi Hard Coating Siloxane & Penyinaran UV',
                    'process_work'        => 'Robot 6-axis spray hard coat dan conveyor masuk UV curing chamber',
                    'function_of_process' => 'Melapisi permukaan luar PC lens dengan lapisan anti-gores dan anti-UV',
                    'function_of_product' => 'Ketahanan gores pensil hardness >= 2H dan tidak menguning',
                    'function_of_work'    => 'Spray nozzle mendistribusikan coating dengan ketebalan 4-6 µm seragam',
                ],
                'failure' => [
                    'failure_mode'           => 'Lapisan coating retak rambut (crazing) atau mengelupas (peeling)',
                    'failure_effect'         => 'Lensa buram setelah terpapar cuaca ekstrim & komplain garansi',
                    'severity'               => 7,
                    'failure_cause'          => 'Dosis radiasi UV curing chamber < 800 mJ/cm² karena lampu UV terdegradasi',
                    'current_prevention'     => 'Penggantian rutin lampu UV tiap 1000 jam pemakaian',
                    'occurrence'             => 2,
                    'current_detection'      => 'Cross-hatch tape test per ASTM D3359 dan radiometer UV puck',
                    'detection'              => 2,
                    'pfmea_ap'               => 'L',
                    'special_characteristics'=> 'Critical',
                    'pfmea_rank'             => 'A',
                    'prevention_action'      => 'Pemasangan online UV intensity monitor real-time',
                    'detection_action'       => 'Interlock conveyor berhenti otomatis jika radiasi UV drop < 850 mJ/cm²',
                    'responsible_person'     => $creatorName,
                    'target_completion'      => date('Y-m-d', strtotime('-18 days')),
                    'status'                 => 'Closed',
                    'action_taken'           => 'Online UV radiometer terintegrasi ke PLC conveyor curing',
                    'completion_date'        => date('Y-m-d', strtotime('-14 days')),
                    'new_severity'           => 7,
                    'new_occurrence'         => 1,
                    'new_detection'          => 2,
                    'pfmea_ap_optimization'  => 'L',
                ],
            ],
            3 => [
                'process' => [
                    'process_item'        => 'OP-30',
                    'process_step'        => 'Sputtering Aluminium pada Base Reflector BMC',
                    'process_work'        => 'Evakuasi chamber hingga high vacuum dan penguapan filamen aluminium',
                    'function_of_process' => 'Membentuk lapisan cermin reflektif seragam pada permukaan optik',
                    'function_of_product' => 'Reflektansi optik >= 85% untuk memaksimalkan pantulan cahaya',
                    'function_of_work'    => 'Tekanan vacuum 2x10^-4 mbar mencegah oksidasi partikel aluminium',
                ],
                'failure' => [
                    'failure_mode'           => 'Lapisan metallizing buram atau melepuh (blistering/peeling)',
                    'failure_effect'         => 'Intensitas cahaya reflektor drop di bawah regulasi SNI/ECE',
                    'severity'               => 8,
                    'failure_cause'          => 'Kevakuman chamber turun akibat kebocoran seal door O-ring',
                    'current_prevention'     => 'Cleaning berkala dan pelumasan vacuum grease pada door seal',
                    'occurrence'             => 2,
                    'current_detection'      => 'Digital Penning vacuum gauge & uji pantul reflektometer',
                    'detection'              => 2,
                    'pfmea_ap'               => 'L',
                    'special_characteristics'=> 'Critical',
                    'pfmea_rank'             => 'A',
                    'prevention_action'      => 'Aplikasi double seal Viton O-ring dengan vacuum leak sensor',
                    'detection_action'       => 'Auto-abort siklus sputtering jika vakum gagal capai target 3 menit',
                    'responsible_person'     => $creatorName,
                    'target_completion'      => date('Y-m-d', strtotime('-16 days')),
                    'status'                 => 'Closed',
                    'action_taken'           => 'Seal Viton dipasang dan PLC interlock aktif',
                    'completion_date'        => date('Y-m-d', strtotime('-12 days')),
                    'new_severity'           => 8,
                    'new_occurrence'         => 1,
                    'new_detection'          => 2,
                    'pfmea_ap_optimization'  => 'L',
                ],
            ],
            4 => [
                'process' => [
                    'process_item'        => 'OP-40',
                    'process_step'        => 'Pemasangan Board LED PCB ke Aluminum Heat Sink',
                    'process_work'        => 'Operator memasang thermal paste dan mengencangkan baut PCB',
                    'function_of_process' => 'Memastikan kontak termal sempurna antara PCB dan heat sink',
                    'function_of_product' => 'Pelepasan panas optimal sehingga LED beroperasi di bawah 105°C',
                    'function_of_work'    => 'Obeng elektrik mengencangkan baut dengan torsi 0.85 Nm',
                ],
                'failure' => [
                    'failure_mode'           => 'Baut mounting dol (stripped thread) atau torsi kurang (< 0.6 Nm)',
                    'failure_effect'         => 'Kontak termal renggang, overheat pada LED memicu LED mati mendadak',
                    'severity'               => 8,
                    'failure_cause'          => 'Keausan bit obeng dan pengaturan torsi manual tanpa kalibrasi harian',
                    'current_prevention'     => 'Kalibrasi torsimeter digital setiap pergantian shift kerja',
                    'occurrence'             => 2,
                    'current_detection'      => 'Obeng elektrik pintar dengan feedback torsi dan sudut OK/NG',
                    'detection'              => 2,
                    'pfmea_ap'               => 'L',
                    'special_characteristics'=> 'Critical',
                    'pfmea_rank'             => 'A',
                    'prevention_action'      => 'Terapkan smart electric screwdriver terkoneksi ke IoT Poka-yoke',
                    'detection_action'       => 'Buzzer & lock jig jika jumlah baut belum 3 titik atau torsi NG',
                    'responsible_person'     => $creatorName,
                    'target_completion'      => date('Y-m-d', strtotime('-15 days')),
                    'status'                 => 'Closed',
                    'action_taken'           => 'Smart screwdriver Atlas Copco terintegrasi ke jig assembly',
                    'completion_date'        => date('Y-m-d', strtotime('-10 days')),
                    'new_severity'           => 8,
                    'new_occurrence'         => 1,
                    'new_detection'          => 2,
                    'pfmea_ap_optimization'  => 'L',
                ],
            ],
            5 => [
                'process' => [
                    'process_item'        => 'OP-50',
                    'process_step'        => 'Perakitan Kabel Harness dan Penguncian Konektor Soket',
                    'process_work'        => 'Operator merutekan kabel ke retainer clip dan menancapkan terminal',
                    'function_of_process' => 'Menyambungkan arus listrik ke modul LED secara aman dan rapi',
                    'function_of_product' => 'Konektivitas listrik stabil tanpa hambatan dan bebas korsleting',
                    'function_of_work'    => 'Terminal Position Assurance (TPA) lock mengunci terminal lance pin',
                ],
                'failure' => [
                    'failure_mode'           => 'Terminal pin tidak terkunci sempurna (terminal push-out)',
                    'failure_effect'         => 'Sirkuit listrik terbuka, lampu sein / senja mati total seketika',
                    'severity'               => 8,
                    'failure_cause'          => 'Operator lupa menekan secondary lock TPA hingga bunyi klik',
                    'current_prevention'     => 'Standar Operasional Prosedur (SOP) perakitan konektor',
                    'occurrence'             => 2,
                    'current_detection'      => 'Pull test manual pada kabel dan uji kontinuitas listrik',
                    'detection'              => 2,
                    'pfmea_ap'               => 'L',
                    'special_characteristics'=> 'Critical',
                    'pfmea_rank'             => 'A',
                    'prevention_action'      => 'Poka-yoke jig testing dengan pin sensor penekan secondary lock',
                    'detection_action'       => 'Electrical continuity tester otomatis mengunci part jika TPA belum klik',
                    'responsible_person'     => $creatorName,
                    'target_completion'      => date('Y-m-d', strtotime('-14 days')),
                    'status'                 => 'Closed',
                    'action_taken'           => 'Jig tester kontinuitas dengan sensor TPA aktif di line assy',
                    'completion_date'        => date('Y-m-d', strtotime('-9 days')),
                    'new_severity'           => 8,
                    'new_occurrence'         => 1,
                    'new_detection'          => 2,
                    'pfmea_ap_optimization'  => 'L',
                ],
            ],
            6 => [
                'process' => [
                    'process_item'        => 'OP-60',
                    'process_step'        => 'Pengelasan Ultrasonik Housing ke Outer Lens',
                    'process_work'        => 'Operator meletakkan housing & lens ke anvil jig dan menekan dual push button',
                    'function_of_process' => 'Menyambungkan material housing dan lens menjadi satu kesatuan kedap air',
                    'function_of_product' => 'Kekuatan sambungan kedap air hermetik standar IP67',
                    'function_of_work'    => 'Ultrasonic horn mentransfer energi getar 20 kHz melelehkan energy director',
                ],
                'failure' => [
                    'failure_mode'           => 'Micro bonding gap sepanjang garis las ultrasonic perimeter',
                    'failure_effect'         => 'Kebocoran air saat hujan sehingga lens berembun dan merusak PCB',
                    'severity'               => 7,
                    'failure_cause'          => 'Fluktuasi amplitudo ultrasonic horn atau ketinggian fixture aus',
                    'current_prevention'     => 'Preventive maintenance jig fixture tiap minggu dan sensor ketinggian',
                    'occurrence'             => 2,
                    'current_detection'      => '100% Air Leak Decay Tester (ambang batas 0.5 kPa / 10s)',
                    'detection'              => 2,
                    'pfmea_ap'               => 'L',
                    'special_characteristics'=> 'Critical',
                    'pfmea_rank'             => 'A',
                    'prevention_action'      => 'Kunci parameter amplitudo generator dan collapse distance limit',
                    'detection_action'       => 'Integrasi data logger ultrasonic dengan barcode stamping printer',
                    'responsible_person'     => $creatorName,
                    'target_completion'      => date('Y-m-d', strtotime('-12 days')),
                    'status'                 => 'Closed',
                    'action_taken'           => 'Parameter terkunci dengan password dan interlock data logger aktif',
                    'completion_date'        => date('Y-m-d', strtotime('-8 days')),
                    'new_severity'           => 7,
                    'new_occurrence'         => 1,
                    'new_detection'          => 2,
                    'pfmea_ap_optimization'  => 'L',
                ],
            ],
            7 => [
                'process' => [
                    'process_item'        => 'OP-70',
                    'process_step'        => 'Pemasangan Cap Ventilasi Membran Breathable',
                    'process_work'        => 'Pneumatic cylinder menekan vent cap masuk ke boss lubang housing',
                    'function_of_process' => 'Menyediakan sirkulasi udara mikro tanpa membiarkan air masuk',
                    'function_of_product' => 'Keseimbangan tekanan udara internal mencegah kondensasi embun berat',
                    'function_of_work'    => 'Gaya tekan silinder 40 N mengunci barbed rib vent cap ke housing',
                ],
                'failure' => [
                    'failure_mode'           => 'Membran PTFE tersumbat atau tertusuk robek saat penekanan',
                    'failure_effect'         => 'Sirkulasi udara tersumbat menimbulkan embun permanen di dalam lampu',
                    'severity'               => 6,
                    'failure_cause'          => 'Stroke silinder pneumatic terlalu panjang (over-stroke)',
                    'current_prevention'     => 'Mechanical stopper solid pada jig penekan silinder',
                    'occurrence'             => 2,
                    'current_detection'      => 'Uji aliran udara (airflow rate test) sampling per lot',
                    'detection'              => 2,
                    'pfmea_ap'               => 'L',
                    'special_characteristics'=> 'Major',
                    'pfmea_rank'             => 'B',
                    'prevention_action'      => 'Gunakan vent cap tipe ultrasonic welding pre-assembled',
                    'detection_action'       => 'Sensor stroke LVDT digital memverifikasi kedalaman tekan cap',
                    'responsible_person'     => $creatorName,
                    'target_completion'      => date('Y-m-d', strtotime('-10 days')),
                    'status'                 => 'Closed',
                    'action_taken'           => 'Mechanical stopper disetel presisi dan verifikasi LVDT terpasang',
                    'completion_date'        => date('Y-m-d', strtotime('-7 days')),
                    'new_severity'           => 6,
                    'new_occurrence'         => 1,
                    'new_detection'          => 2,
                    'pfmea_ap_optimization'  => 'L',
                ],
            ],
            8 => [
                'process' => [
                    'process_item'        => 'OP-80',
                    'process_step'        => 'Pengujian Kebocoran Udara Bertekanan Positif',
                    'process_work'        => 'Part dikepit fixture silikon dan diberi tekanan udara 15 kPa',
                    'function_of_process' => 'Memverifikasi kekedapan air seluruh sambungan secara non-destruktif',
                    'function_of_product' => 'Jaminan 100% bebas kebocoran air (zero water ingress leak)',
                    'function_of_work'    => 'Sensor diferensial Cosmo mengukur pressure drop selama 10 detik',
                ],
                'failure' => [
                    'failure_mode'           => 'False OK akibat seal fixture bocor atau penyumbatan nozzle tester',
                    'failure_effect'         => 'Lampu bocor lolos ke perakitan kendaraan konsumen',
                    'severity'               => 7,
                    'failure_cause'          => 'Seal karet silikon pada fixture robek atau tertutup partikel asing',
                    'current_prevention'     => 'Pembersihan seal fixture tiap awal shift dan master leak test',
                    'occurrence'             => 2,
                    'current_detection'      => 'Uji harian dengan master piece OK dan master leak NG nozzle 0.5 cc',
                    'detection'              => 2,
                    'pfmea_ap'               => 'L',
                    'special_characteristics'=> 'Critical',
                    'pfmea_rank'             => 'A',
                    'prevention_action'      => 'Otomatisasi pengujian master part sebelum line produksi di-start',
                    'detection_action'       => 'Sistem PLC mewajibkan verifikasi master NG setiap 4 jam sekali',
                    'responsible_person'     => $creatorName,
                    'target_completion'      => date('Y-m-d', strtotime('-8 days')),
                    'status'                 => 'Closed',
                    'action_taken'           => 'Sistem interlock master verification 4 jam aktif di tester leak',
                    'completion_date'        => date('Y-m-d', strtotime('-5 days')),
                    'new_severity'           => 7,
                    'new_occurrence'         => 1,
                    'new_detection'          => 2,
                    'pfmea_ap_optimization'  => 'L',
                ],
            ],
            9 => [
                'process' => [
                    'process_item'        => 'OP-90',
                    'process_step'        => 'Pengukuran Intensitas Lux dan Penyetelan Arah Sinar',
                    'process_work'        => 'Lampu dinyalakan di dalam dark tunnel dan kamera CCD mengukur cut-off',
                    'function_of_process' => 'Menyelaraskan distribusi sorotan cahaya sesuai regulasi keselamatan ECE',
                    'function_of_product' => 'Sorotan cahaya menerangi jalan optimal tanpa menyilaukan lawan arah',
                    'function_of_work'    => 'Baut aiming diputar servo motor otomatis hingga garis cut-off tepat',
                ],
                'failure' => [
                    'failure_mode'           => 'Cut-off line miring atau intensitas cahaya di bawah standar regulasi',
                    'failure_effect'         => 'Sorotan lampu menyilaukan pengemudi berlawanan arah jalan',
                    'severity'               => 7,
                    'failure_cause'          => 'Dudukan mounting bracket pada jig tunnel bergeser atau kendor',
                    'current_prevention'     => 'Inspeksi berkala kelurusan laser alignment jig tunnel setiap hari',
                    'occurrence'             => 2,
                    'current_detection'      => 'Analisis software CCD image recognition dengan toleransi ±0.2°',
                    'detection'              => 2,
                    'pfmea_ap'               => 'L',
                    'special_characteristics'=> 'Critical',
                    'pfmea_rank'             => 'A',
                    'prevention_action'      => 'Pemasangan zero-point referencing probe pada fixture aiming',
                    'detection_action'       => 'Alarm otomatis menyala jika kalibrasi tunnel menyimpang > 0.05°',
                    'responsible_person'     => $creatorName,
                    'target_completion'      => date('Y-m-d', strtotime('-7 days')),
                    'status'                 => 'Closed',
                    'action_taken'           => 'Optical alignment laser zero-point terpasang dan tervalidasi',
                    'completion_date'        => date('Y-m-d', strtotime('-4 days')),
                    'new_severity'           => 7,
                    'new_occurrence'         => 1,
                    'new_detection'          => 2,
                    'pfmea_ap_optimization'  => 'L',
                ],
            ],
            10 => [
                'process' => [
                    'process_item'        => 'OP-100',
                    'process_step'        => 'Pemeriksaan Visual Akhir, Penempelan Film Proteksi & Barcode',
                    'process_work'        => 'Inspector memeriksa tampilan fisik dan menempelkan barcode shipping',
                    'function_of_process' => 'Memastikan produk akhir sempurna dari cacat fisik sebelum dikirim',
                    'function_of_product' => 'Produk tiba di line perakitan OEM dalam kondisi prima bebas cacat',
                    'function_of_work'    => 'Film proteksi elektrostatis melindungi permukaan lensa dari gesekan',
                ],
                'failure' => [
                    'failure_mode'           => 'Goresan halus (scratch) pada lensa atau salah tempel label barcode',
                    'failure_effect'         => 'Penolakan part oleh customer OEM saat receiving inspection',
                    'severity'               => 5,
                    'failure_cause'          => 'Sarung tangan operator kasar atau barcode printer salah memilih template',
                    'current_prevention'     => 'Wajib mengenakan sarung tangan antistatik microfiber lembut',
                    'occurrence'             => 2,
                    'current_detection'      => 'Inspeksi 100% dengan pencahayaan 1500 Lux & barcode verification scan',
                    'detection'              => 2,
                    'pfmea_ap'               => 'L',
                    'special_characteristics'=> 'Minor',
                    'pfmea_rank'             => 'B',
                    'prevention_action'      => 'Gunakan barcode scanner interlock dengan printer label',
                    'detection_action'       => '2D barcode scanner memvalidasi part number sebelum karton ditutup',
                    'responsible_person'     => $creatorName,
                    'target_completion'      => date('Y-m-d', strtotime('-5 days')),
                    'status'                 => 'Closed',
                    'action_taken'           => 'Barcode verifier terintegrasi dan sarung tangan microfiber diterapkan',
                    'completion_date'        => date('Y-m-d', strtotime('-2 days')),
                    'new_severity'           => 5,
                    'new_occurrence'         => 1,
                    'new_detection'          => 2,
                    'pfmea_ap_optimization'  => 'L',
                ],
            ],
        ];

        // Loop 1 to 3 Dokumen
        for ($i = 1; $i <= 3; $i++) {
            $numString = str_pad($i, 3, '0', STR_PAD_LEFT);
            $docNumber = "PFMEA/{$year}/{$numString}";
            $meta = $docMeta[$i];

            // 3 Scenarios: 1 = Approved (Full 10 rows), 2 = Waiting Approval, 3 = Under Revision
            $isApproved = ($i === 1);
            $isWaiting  = ($i === 2);
            $isRevision = ($i === 3);

            $status = $isApproved ? 'Approved' : ($isWaiting ? 'Waiting' : 'Under Revision');
            $approvalStatus = $isApproved ? ApprovalStatus::APPROVED : ($isWaiting ? 'pending' : 'in_progress');
            $currentStep = $isApproved ? 6 : 1;
            $revStr = $isApproved ? 'Rev. 02' : ($isRevision ? 'Rev. 01' : 'No Rev');
            $isCompleted = $isApproved;

            $dfmea = \App\Models\DfmeaHeader::where('document_number', "DFMEA/{$year}/{$numString}")->first();

            $masterPart = \App\Models\MasterPart::where('part_number', $meta['part_no'])->first();
            $partName = $masterPart ? $masterPart->part_name : $meta['part_name'];
            $custName = $masterPart?->customer ? $masterPart->customer->name : $meta['cust'];
            $modelName = $masterPart?->model ?: $meta['model'];
            $subject = "{$partName} ({$meta['part_no']}) - {$meta['process']}";

            $header = PfmeaHeader::create([
                'pfmea_number'           => $docNumber,
                'dfmea_header_id'        => $dfmea?->id,
                'company_name'           => 'PT X',
                'plant_location'         => 'Plant 1 - Assembly Hall',
                'customer_name'          => $custName,
                'model_year'             => $modelName,
                'subject'                => $subject,
                'pfmea_start'            => date('Y-m-d', strtotime('-60 days')),
                'pfmea_revision'         => date('Y-m-d', strtotime('-10 days')),
                'revision'               => $revStr,
                'revision_description'   => "Optimasi parameter dan kendali proses {$subject}",
                'revision_category'      => 'new',
                'cross_functional'       => 'PE, QA, Produksi, ME, PPIC',
                'process_responsibility' => $creatorName,
                'confidentiality_level'  => 'Confidential',
                'type_doc'               => 'PFMEA',
                'status'                 => $status,
                'approval_status'        => $approvalStatus,
                'created_by'             => $creatorId,
                'current_step'           => $currentStep,
                'is_completed'           => $isCompleted,
            ]);

            // Dokumen 1: Buat 10 baris proses & failure lengkap!
            if ($i === 1) {
                foreach ($doc1Rows as $row) {
                    $procData = $row['process'];
                    $procData['pfmea_header_id'] = $header->id;
                    $proc = PfmeaProcess::create($procData);

                    $failData = $row['failure'];
                    $failData['pfmea_header_id'] = $header->id;
                    $failData['process_id'] = $proc->id;
                    PfmeaFailures::create($failData);
                }
            } else {
                // Dokumen 2 & 3: Buat 2 baris realistis
                $row1 = $doc1Rows[$i === 2 ? 2 : 3];
                $proc1Data = $row1['process'];
                $proc1Data['pfmea_header_id'] = $header->id;
                $proc1 = PfmeaProcess::create($proc1Data);

                $fail1Data = $row1['failure'];
                $fail1Data['pfmea_header_id'] = $header->id;
                $fail1Data['process_id'] = $proc1->id;
                PfmeaFailures::create($fail1Data);

                $row2 = $doc1Rows[$i === 2 ? 4 : 5];
                $proc2Data = $row2['process'];
                $proc2Data['pfmea_header_id'] = $header->id;
                $proc2 = PfmeaProcess::create($proc2Data);

                $fail2Data = $row2['failure'];
                $fail2Data['pfmea_header_id'] = $header->id;
                $fail2Data['process_id'] = $proc2->id;
                PfmeaFailures::create($fail2Data);
            }

            // Histori Revisi lengkap dengan Snapshots
            if ($isApproved) {
                PfmeaRevisionHistory::create([
                    'pfmea_header_id'   => $header->id,
                    'revision'          => 'No Rev',
                    'description'       => 'Dokumen rilis awal (Original Release)',
                    'revision_category' => 'new',
                    'engineer'          => $creatorName,
                    'revision_date'     => date('Y-m-d', strtotime('-45 days')),
                    'is_processed'      => true,
                    'header_snapshot'   => PfmeaService::buildHeaderSnapshot($header),
                    'details_snapshot'  => PfmeaService::buildDetailsSnapshot($header),
                ]);

                PfmeaRevisionHistory::create([
                    'pfmea_header_id'   => $header->id,
                    'revision'          => 'Rev. 01',
                    'description'       => 'Penyesuaian parameter kontrol proses & verifikasi jig',
                    'revision_category' => 'Engineering change request (internal)',
                    'engineer'          => $creatorName,
                    'revision_date'     => date('Y-m-d', strtotime('-25 days')),
                    'is_processed'      => true,
                    'header_snapshot'   => PfmeaService::buildHeaderSnapshot($header),
                    'details_snapshot'  => PfmeaService::buildDetailsSnapshot($header),
                ]);

                PfmeaRevisionHistory::create([
                    'pfmea_header_id'   => $header->id,
                    'revision'          => 'Rev. 02',
                    'description'       => "Revisi terkini: {$header->revision_description}",
                    'revision_category' => 'Engineering change request (internal)',
                    'engineer'          => $creatorName,
                    'revision_date'     => date('Y-m-d', strtotime('-10 days')),
                    'is_processed'      => true,
                    'header_snapshot'   => PfmeaService::buildHeaderSnapshot($header),
                    'details_snapshot'  => PfmeaService::buildDetailsSnapshot($header),
                ]);
            } elseif ($isRevision) {
                PfmeaRevisionHistory::create([
                    'pfmea_header_id'   => $header->id,
                    'revision'          => 'No Rev',
                    'description'       => 'Dokumen rilis awal (Original Release)',
                    'revision_category' => 'new',
                    'engineer'          => $creatorName,
                    'revision_date'     => date('Y-m-d', strtotime('-30 days')),
                    'is_processed'      => true,
                    'header_snapshot'   => PfmeaService::buildHeaderSnapshot($header),
                    'details_snapshot'  => PfmeaService::buildDetailsSnapshot($header),
                ]);

                PfmeaRevisionHistory::create([
                    'pfmea_header_id'   => $header->id,
                    'revision'          => 'Rev. 01',
                    'description'       => "Revisi sedang diproses: {$header->revision_description}",
                    'revision_category' => 'Engineering change request (internal)',
                    'engineer'          => $creatorName,
                    'revision_date'     => date('Y-m-d', strtotime('-5 days')),
                    'is_processed'      => false,
                    'header_snapshot'   => PfmeaService::buildHeaderSnapshot($header),
                    'details_snapshot'  => PfmeaService::buildDetailsSnapshot($header),
                ]);
            } else {
                // Waiting Approval (No Rev)
                PfmeaRevisionHistory::create([
                    'pfmea_header_id'   => $header->id,
                    'revision'          => 'No Rev',
                    'description'       => 'Dokumen rilis awal (Original Release)',
                    'revision_category' => 'new',
                    'engineer'          => $creatorName,
                    'revision_date'     => date('Y-m-d', strtotime('-5 days')),
                    'is_processed'      => false,
                    'header_snapshot'   => PfmeaService::buildHeaderSnapshot($header),
                    'details_snapshot'  => PfmeaService::buildDetailsSnapshot($header),
                ]);
            }

            // Buat Approvals
            if ($isApproved) {
                foreach ($masters as $master) {
                    PfmeaApproval::create([
                        'pfmea_header_id'          => $header->id,
                        'pfmea_approval_master_id' => $master->id,
                        'step'                     => $master->step,
                        'is_parallel'              => $master->is_parallel,
                        'user_id'                  => $master->user_id,
                        'status'                   => ApprovalStatus::APPROVED,
                        'notes'                    => 'Disetujui. Sesuai standar proses manufaktur.',
                        'acted_at'                 => now()->subDays(10),
                    ]);
                }
            } else {
                foreach ($masters as $master) {
                    PfmeaApproval::create([
                        'pfmea_header_id'          => $header->id,
                        'pfmea_approval_master_id' => $master->id,
                        'step'                     => $master->step,
                        'is_parallel'              => $master->is_parallel,
                        'user_id'                  => $master->user_id,
                        'status'                   => 'pending',
                        'notes'                    => null,
                        'acted_at'                 => null,
                    ]);
                }
            }
        }

        $this->command->info("3 Sample Dokumen PFMEA berhasil dibuat (Dokumen 1 memiliki 10 baris proses & failure lengkap)!");
    }
}
