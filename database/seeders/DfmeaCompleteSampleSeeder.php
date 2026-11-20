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

class DfmeaCompleteSampleSeeder extends Seeder
{
    /**
     * Menjalankan seeder untuk 1 dokumen DFMEA yang sangat lengkap
     * dengan 10 baris detail teknis, riwayat revisi bertingkat (No Rev, Rev 01, Rev 02),
     * snapshot data komprehensif, serta sequential approval yang telah disetujui.
     */
    public function run()
    {
        $year = date('Y');

        // 1. Resolve Creator (Design Engineer - Andreas Adhi Purnawan)
        $creator = User::where('username', 'andreas.a')
            ->orWhere('email', 'like', '%andreas%')
            ->orWhere('name', 'like', '%Andreas%')
            ->first() ?? User::where('username', 'ridwan.m')->first() ?? User::first();
        $creatorId = $creator?->id ?? 1;

        // 2. Resolve Step 1 Checker (SPV R&D Product Engineering - M. Ridwan)
        $checker = User::where('username', 'ridwan.m')->first()
            ?? User::where('dept_id', 3)->where('position_id', 3)->first()
            ?? $creator;

        // 3. Resolve Step 2 Final Approver (Dept Head Product Engineering - Antony)
        $deptHead = User::where('dept_id', 3)->where('position_id', 2)->first()
            ?? User::where('username', 'antony')->first()
            ?? User::role('Department Head')->first()
            ?? User::skip(1)->first()
            ?? $creator;

        $partNumber = '81110-BZ950';

        // Bersihkan data lama jika part number ini sudah ada sebelumnya (idempoten)
        $existing = DfmeaHeader::where('part_number', $partNumber)->first();
        if ($existing) {
            $docNumber = $existing->document_number;
            $existing->details()->delete();
            $existing->revisionHistories()->delete();
            $existing->approvals()->delete();
            $existing->delete();
        } else {
            $seq = DfmeaHeader::whereYear('publish_date', $year)->orWhereYear('created_at', $year)->count() + 1;
            do {
                $numString = str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
                $docNumber = "DFMEA/{$year}/{$numString}";
                $exists = DfmeaHeader::where('document_number', $docNumber)->exists();
                if ($exists) {
                    $seq++;
                }
            } while ($exists);
        }

        $revStr = 'Rev. 02';
        $publishDate = date('Y-m-d', strtotime('-15 days'));

        // 4. Buat DFMEA Header Lengkap
        $header = DfmeaHeader::create([
            'document_number'        => $docNumber,
            'publish_date'           => $publishDate,
            'customer_name'          => 'PT Toyota Motor Manufacturing Indonesia',
            'part_name'              => 'Bi-Beam LED Projector Headlamp Unit with Adaptive Driving Beam',
            'part_number'            => $partNumber,
            'model'                  => 'D74A / All New Yaris Cross Hybrid 2026',
            'responsible_engineer'   => $creator?->name ?? 'Andreas Adhi Purnawan',
            'revision'               => $revStr,
            'revision_category'      => 'Engineering change request (internal)',
            'revision_description'   => 'Optimasi komprehensif sistem optik Bi-Beam Projector, manajemen termal heat pipe, dan ultrasonik hermetic sealing housing',
            'status'                 => 'Approved',
            'approval_status'        => ApprovalStatus::APPROVED,
            'created_by'             => $creatorId,
            'current_step'           => 2,
            'is_completed'           => true,
        ]);

        // 5. 10 Baris Detail DFMEA Lengkap & Mendalam (Automotive Lighting High-Tech Subsystems)
        $details = [
            1 => [
                'item_function'      => 'Projector Optical Glass Lens & Solenoid Cutoff Shield Mechanism',
                'requirement'        => 'Garis batas terang-gelap (cutoff gradient) G > 0.08 per ECE R112 & batas silau glare < 1.0 lux pada titik B50L',
                'failure_mode'       => 'Solenoid cutoff shutter mengalami sticking/macet saat perpindahan high beam ke low beam',
                'potential_effect'   => 'Sinar lampu high beam menyala terus menerus dan menyilaukan pengendara dari arah berlawanan (Regulator Safety Issue)',
                'severity'           => 9,
                'classification'     => 'Critical',
                'potential_cause'    => 'Toleransi clearance pivot shaft solenoid terlalu rapat (< 0.04 mm) saat memuai pada suhu operasi 85°C',
                'occurrence'         => 2,
                'current_prevention' => 'Penerapan toleransi clearance shaft H7/g6 (0.08 - 0.12 mm) dan pelapis kering dry PTFE fluoropolymer',
                'current_detection'  => 'Automated goniophotometer optical beam scan 100% dan uji endurance 100.000 siklus switching suhu 85°C',
                'detection'          => 2,
                'recommended_action' => 'Implementasi dual return spring dari bahan Inconel 718 dan penambahan damper stopper silikon tahan 150°C',
                'responsibility'     => 'PE Design / ' . ($creator?->name ?? 'Andreas Adhi Purnawan'),
                'target_date'        => date('Y-m-d', strtotime('-25 days')),
                'action_taken'       => 'Dual return spring Inconel dipasang; lolos uji siklus 150.000 kali pada suhu 90°C dengan nol insiden sticking',
                'severity_after'     => 9,
                'occurrence_after'   => 1,
                'detection_after'    => 2,
            ],
            2 => [
                'item_function'      => 'High-Power LED Emitter Array Copper Heat Pipe & Aluminum Heat Sink',
                'requirement'        => 'Suhu junction LED chip Tj < 105°C pada suhu ruang ambient 85°C pada konsumsi daya penuh 45W',
                'failure_mode'       => 'Overheating termal memicu degradasi luminous flux > 30% dan pergeseran koordinat warna cahaya (CCT color shift)',
                'potential_effect'   => 'Intensitas cahaya redup mengurangi jarak pandang pengemudi di malam hari dan memperpendek usia LED',
                'severity'           => 8,
                'classification'     => 'Critical',
                'potential_cause'    => 'Thermal interface grease mengalami pump-out dan void mikro akibat ekspansi panas-dingin berulang',
                'occurrence'         => 3,
                'current_prevention' => 'Spesifikasi Phase Change Material (PCM) pad menggantikan grease konvensional dengan konduktivitas > 4.5 W/mK',
                'current_detection'  => 'Thermal imaging thermography camera test & uji thermal shock siklus -40°C hingga +105°C (500 siklus)',
                'detection'          => 2,
                'recommended_action' => 'Optimasi jarak pitch sirip (fin pitch 3.2 mm) pada heat sink die-cast aluminium ADC12 via simulasi CFD',
                'responsibility'     => 'Thermal Eng / ' . ($creator?->name ?? 'Andreas Adhi Purnawan'),
                'target_date'        => date('Y-m-d', strtotime('-22 days')),
                'action_taken'       => 'Fin geometry diperbarui, suhu junction stabil di 91.5°C pada beban maksimum; thermal shock 500 siklus lulus',
                'severity_after'     => 8,
                'occurrence_after'   => 1,
                'detection_after'    => 2,
            ],
            3 => [
                'item_function'      => 'Housing Body & Outer Lens Ultrasonic Perimeter Welding Sealing',
                'requirement'        => 'Penyegelan kedap air IP67 dan tingkat kebocoran udara differential pressure leak < 0.3 kPa / 10 detik',
                'failure_mode'       => 'Retak mikro (micro-crack) atau incomplete weld seam pada radius kontur lengkungan housing',
                'potential_effect'   => 'Rembesan air hujan masuk ke dalam unit lampu memicu kondensasi embun parah dan korosi modul elektronik',
                'severity'           => 7,
                'classification'     => 'Major',
                'potential_cause'    => 'Defleksi elastis fixture anvil ultrasonic saat clamping bertekanan tinggi di area sudut lengkung',
                'occurrence'         => 2,
                'current_prevention' => 'Desain lidah stepped tongue-and-groove dengan continuous energy director segitiga tinggi 0.85 mm',
                'current_detection'  => '100% Differential Pressure Air Leak Decay Tester di akhir lini assembly & uji rendam air IPX7',
                'detection'          => 2,
                'recommended_action' => 'Penguatan nest fixture dengan kontur billet aluminium 7075 dan penambahan vacuum nest pneumatic clamping',
                'responsibility'     => 'Tooling & Mold Design / ' . ($creator?->name ?? 'Andreas Adhi Purnawan'),
                'target_date'        => date('Y-m-d', strtotime('-20 days')),
                'action_taken'       => 'Fixture nest diperkuat CNC 7075; melt collapse weld terkunci konsisten pada toleransi 0.75 ± 0.05 mm',
                'severity_after'     => 7,
                'occurrence_after'   => 1,
                'detection_after'    => 2,
            ],
            4 => [
                'item_function'      => 'Adaptive Driving Beam (ADB) Dual-Axis Stepper Aiming Actuator',
                'requirement'        => 'Akurasi pembidikan sudut horizontal/vertikal ±0.05° dengan gear backlash < 0.1 mm',
                'failure_mode'       => 'Roda gigi pinion actuator aus atau tergelincir memicu deviasi orientasi arah sinar proyektor',
                'potential_effect'   => 'Arah berkas sinar lampu miring ke atas (menyilaukan lawan) atau terlalu rendah (jarak pandang pendek)',
                'severity'           => 8,
                'classification'     => 'Critical',
                'potential_cause'    => 'Roda gigi polimer POM non-reinforced mengalami fatigue creep di bawah torsi akselerasi getaran jalan',
                'occurrence'         => 2,
                'current_prevention' => 'Penggunaan material roda gigi PA66-GF30 (reinforced 30% glass fiber) dengan pelumas gemuk sintetis ester',
                'current_detection'  => 'Laser optical angle tracking tester otomatis & continuous multi-frequency vibration sweep test 10G',
                'detection'          => 2,
                'recommended_action' => 'Peningkatan modul roda gigi dari 0.5 menjadi 0.7 untuk meningkatkan kekuatan bending fatigue gigi 40%',
                'responsibility'     => 'PE Design / ' . ($creator?->name ?? 'Andreas Adhi Purnawan'),
                'target_date'        => date('Y-m-d', strtotime('-18 days')),
                'action_taken'       => 'Gear modul 0.7 diadopsi; lolos uji ketahanan akselerasi 50.000 siklus tanpa keausan yang terukur',
                'severity_after'     => 8,
                'occurrence_after'   => 1,
                'detection_after'    => 2,
            ],
            5 => [
                'item_function'      => 'Outer Polycarbonate Lens Siloxane Hard Coating & UV Barrier',
                'requirement'        => 'Kekeruhan haze rate < 1.0% setelah Taber Abrasion Test 500 siklus & Delta E < 2.0 setelah 1500h Xenon Arc',
                'failure_mode'       => 'Lapisan hard coat terkelupas (delaminasi) atau micro-crazing setelah terpapar sinar matahari dan cuaca ekstrem',
                'potential_effect'   => 'Mika lampu menguning dan buram, estetika kendaraan turun drastis, serta efisiensi transmisi cahaya turun > 15%',
                'severity'           => 6,
                'classification'     => 'Major',
                'potential_cause'    => 'Waktu flash-off primer curing tidak stabil akibat fluktuasi kelembaban ruangan spray booth',
                'occurrence'         => 2,
                'current_prevention' => 'Dual-cure thermal polysiloxane system dengan silane adhesion promoter dan kontrol cleanroom Class 10.000',
                'current_detection'  => 'Cross-cut tape adhesion test per ISO 2409 (Class 0) dan boiling water immersion soak test 2 jam',
                'detection'          => 2,
                'recommended_action' => 'Integrasi sensor kelembaban otomatis pada oven curing untuk mengunci kelembaban udara pada 45 ± 5% RH',
                'responsibility'     => 'Surface Finishing Eng / ' . ($creator?->name ?? 'Andreas Adhi Purnawan'),
                'target_date'        => date('Y-m-d', strtotime('-16 days')),
                'action_taken'       => 'Sistem kontrol RH otomatis diimplementasikan; adhesi Class 0 lolos 100% dan uji Xenon 1500 jam tervalidasi',
                'severity_after'     => 6,
                'occurrence_after'   => 1,
                'detection_after'    => 2,
            ],
            6 => [
                'item_function'      => 'GORE-TEX Micro-Porous Breathable Vent Cap & Pressure Equalizer',
                'requirement'        => 'Laju aliran udara airflow > 80 ml/min pada delta P 70 mbar dengan water entry pressure > 50 kPa',
                'failure_mode'       => 'Membran membran tersumbat atau sobek akibat semprotan air jet bertekanan tinggi saat pencucian mobil',
                'potential_effect'   => 'Perbedaan tekanan udara internal memicu kondensasi air parah di dalam rumah lampu atau rembesan air',
                'severity'           => 7,
                'classification'     => 'Major',
                'potential_cause'    => 'Penempatan letak vent cap tidak memiliki pelindung labirin pelindung semprotan langsung',
                'occurrence'         => 2,
                'current_prevention' => 'Desain tudung labirin splash guard terintegrasi 360 derajat di sekeliling dudukan membran vent',
                'current_detection'  => 'Uji semprot air bertekanan tinggi IPX6K / IPX9K (100 bar, 80°C) & vacuum decay breathing test',
                'detection'          => 2,
                'recommended_action' => 'Pindahkan posisi ventilasi ke dinding belakang bawah housing dengan orientasi menghadap ke bawah 45°',
                'responsibility'     => 'PE Design / ' . ($creator?->name ?? 'Andreas Adhi Purnawan'),
                'target_date'        => date('Y-m-d', strtotime('-14 days')),
                'action_taken'       => 'Vent cap diposisikan di sisi belakang dengan baffle pelindung; lulus uji semprot air 100 bar IPX9K bebas bocor',
                'severity_after'     => 7,
                'occurrence_after'   => 1,
                'detection_after'    => 2,
            ],
            7 => [
                'item_function'      => 'Electronic Control Driver PCB CAN-FD Bus & EMI Shielding Metal Can',
                'requirement'        => 'Emisi radiasi elektromagnetik memenuhi CISPR 25 Class 5 dan imunitas lonjakan tegangan transient ISO 7637-2',
                'failure_mode'       => 'Noise switching DC-DC converter memicu interferensi elektromagnetik (EMI) pada modul sensor ADAS dan radio',
                'potential_effect'   => 'Gangguan noise audio pada radio penerima dan sinyal error pada controller kamera/radar keselamatan kendaraan',
                'severity'           => 8,
                'classification'     => 'Critical',
                'potential_cause'    => 'Panjang trace switching frekuensi tinggi terlalu panjang sehingga menimbulkan antena radiasi EMI liar',
                'occurrence'         => 2,
                'current_prevention' => 'PCB 4-layer dengan solid internal ground plane, penempatan shielding can kaleng ferrite, dan filter pi input',
                'current_detection'  => 'Uji emisi anechoic chamber EMC per standar CISPR 25 Class 5 dengan spectrum analyzer RF',
                'detection'          => 2,
                'recommended_action' => 'Pemasangan common-mode choke ganda dan kapasitor decoupling keramik X7R low-ESR tepat di soket daya',
                'responsibility'     => 'Hardware Electronic Eng / ' . ($creator?->name ?? 'Andreas Adhi Purnawan'),
                'target_date'        => date('Y-m-d', strtotime('-12 days')),
                'action_taken'       => 'Filter choke ganda terpasang; emisi radiasi turun 19 dBµV/m dan lolos CISPR 25 Class 5 dengan margin 7 dB',
                'severity_after'     => 8,
                'occurrence_after'   => 1,
                'detection_after'    => 2,
            ],
            8 => [
                'item_function'      => 'Wiring Harness Automotive Connector Water Seal & Terminal Position Assurance (TPA)',
                'requirement'        => 'Terminal pin retention pull force > 80 N dan resistansi kontak pin < 5 mOhm setelah siklus getar',
                'failure_mode'       => 'Terminal pin terdorong mundur (terminal backout / push-out) saat proses mating ke soket utama kabel bodi',
                'potential_effect'   => 'Koneksi listrik terputus intermiten sehingga lampu depan mati tiba-tiba saat mobil melewati jalan berlubang',
                'severity'           => 9,
                'classification'     => 'Critical',
                'potential_cause'    => 'Primary locking lance plastik melentur atau patah karena gaya dorong berlebih saat crimping manual',
                'occurrence'         => 2,
                'current_prevention' => 'Desain Terminal Position Assurance (TPA) secondary lock plate yang mencegah terminal bergeser mundur',
                'current_detection'  => '100% Automated Electrical Continuity & Terminal Insertion Depth Pin Test pada test bench perakitan',
                'detection'          => 1,
                'recommended_action' => 'Gunakan TPA cover dengan warna kontras (kuning cerah) sebagai sistem visual Poka-Yoke anti-lupa',
                'responsibility'     => 'PE Design / ' . ($creator?->name ?? 'Andreas Adhi Purnawan'),
                'target_date'        => date('Y-m-d', strtotime('-10 days')),
                'action_taken'       => 'Konektor dengan dual-lock TPA kuning diadopsi; verifikasi 20.000 unit produksi nol kasus pin backout',
                'severity_after'     => 9,
                'occurrence_after'   => 1,
                'detection_after'    => 1,
            ],
            9 => [
                'item_function'      => 'Daytime Running Lamp (DRL) Optical PMMA Light Guide & Uniformity Prism',
                'requirement'        => 'Keseragaman luminansi cahaya (luminance uniformity) > 85% sepanjang bilah light guide 480 mm tanpa hot-spot',
                'failure_mode'       => 'Distribusi prisma micro-pattern tidak rata memicu efek garis cahaya berbintik-bintik dan bergradasi belang',
                'potential_effect'   => 'Penurunan nilai visual estetika lampu daytime running lamp premium dan ketidakpuasan konsumen',
                'severity'           => 5,
                'classification'     => 'Minor',
                'potential_cause'    => 'Variasi kedalaman laser texturing pada cetakan mold core akibat keausan ujung elektroda pemesinan',
                'occurrence'         => 3,
                'current_prevention' => 'Kompensasi ray-tracing software simulasi SPEOS dan micro-step milling CNC dengan feedback laser mikron',
                'current_detection'  => '2D CCD Photometric Imaging Luminance Camera Mapping di ruang inspeksi optik gelap (dark room)',
                'detection'          => 2,
                'recommended_action' => 'Standarisasi kalibrasi daya laser machining mold setiap 40 jam operasional dan inspeksi optik cetakan',
                'responsibility'     => 'Optical Engineering / ' . ($creator?->name ?? 'Andreas Adhi Purnawan'),
                'target_date'        => date('Y-m-d', strtotime('-8 days')),
                'action_taken'       => 'Mold core direkondisi dengan kalibrasi laser terstandar; keseragaman cahaya tercapai 92.4% tanpa hot-spot',
                'severity_after'     => 5,
                'occurrence_after'   => 1,
                'detection_after'    => 2,
            ],
            10 => [
                'item_function'      => 'Vehicle Chassis Body Mounting Bracket & Vibration Damping Bushing',
                'requirement'        => 'Frekuensi resonansi alami (natural frequency) struktur bracket > 50 Hz untuk menghindari resonansi getaran mesin',
                'failure_mode'       => 'Bracket mounting retak lelah (fatigue failure) akibat resonansi siklus getaran jalan frekuensi 35-45 Hz',
                'potential_effect'   => 'Lampu depan bergetar hebat (beam jittering) saat melaju kencang dan potensi dudukan baut patah terlepas',
                'severity'           => 8,
                'classification'     => 'Critical',
                'potential_cause'    => 'Konsentrasi tegangan tarik (stress concentration) pada radius tekukan siku bracket tanpa penopang rib',
                'occurrence'         => 2,
                'current_prevention' => 'Penambahan gusset rib segitiga ganda pada kedua sisi tekukan siku bracket berbahan baja HSLA 440 MPa',
                'current_detection'  => '3-Axis Random Vibration Shaker Table Test (ASD 0.04 g²/Hz, 20-2000 Hz) selama 36 jam per aksis',
                'detection'          => 2,
                'recommended_action' => 'Analisis modal elemen hingga FEA ANSYS untuk menggeser frekuensi alami pertama ke atas 55 Hz',
                'responsibility'     => 'CAE Structural Analysis / ' . ($creator?->name ?? 'Andreas Adhi Purnawan'),
                'target_date'        => date('Y-m-d', strtotime('-6 days')),
                'action_taken'       => 'Struktur gusset rib ganda disetujui; modal analysis mencatat frekuensi alami 58.7 Hz, lulus uji getar 36 jam',
                'severity_after'     => 8,
                'occurrence_after'   => 1,
                'detection_after'    => 2,
            ],
        ];

        // 6. Simpan Detail Rows dan Hitung Nilai RPN
        foreach ($details as $row) {
            $row['dfmea_header_id'] = $header->id;
            $row['revision']        = $revStr;
            $row['rpn']             = $row['severity'] * $row['occurrence'] * $row['detection'];
            $row['rpn_after']       = $row['severity_after'] * $row['occurrence_after'] * $row['detection_after'];
            DfmeaDetail::create($row);
        }

        // 7. Buat Riwayat Revisi Bertingkat Lengkap dengan Snapshots (No Rev, Rev 01, Rev 02)
        DfmeaRevisionHistory::create([
            'dfmea_header_id'   => $header->id,
            'revision'          => 'No Rev',
            'description'       => 'Dokumen rilis awal desain konsep prototype Bi-Beam LED Headlamp (Original Release)',
            'revision_category' => 'new',
            'engineer'          => $creator?->name ?? 'Andreas Adhi Purnawan',
            'revision_date'     => date('Y-m-d', strtotime('-45 days')),
            'is_processed'      => true,
            'header_snapshot'   => DfmeaService::buildHeaderSnapshot($header),
            'details_snapshot'  => DfmeaService::buildDetailsSnapshot($header),
        ]);

        DfmeaRevisionHistory::create([
            'dfmea_header_id'   => $header->id,
            'revision'          => 'Rev. 01',
            'description'       => 'Pembaruan celah toleransi pivot shaft solenoid cutoff shield dan optimasi ketebalan housing weld seam',
            'revision_category' => 'Engineering change request (internal)',
            'engineer'          => $creator?->name ?? 'Andreas Adhi Purnawan',
            'revision_date'     => date('Y-m-d', strtotime('-25 days')),
            'is_processed'      => true,
            'header_snapshot'   => DfmeaService::buildHeaderSnapshot($header),
            'details_snapshot'  => DfmeaService::buildDetailsSnapshot($header),
        ]);

        DfmeaRevisionHistory::create([
            'dfmea_header_id'   => $header->id,
            'revision'          => $revStr,
            'description'       => $header->revision_description,
            'revision_category' => 'Engineering change request (internal)',
            'engineer'          => $creator?->name ?? 'Andreas Adhi Purnawan',
            'revision_date'     => $publishDate,
            'is_processed'      => true,
            'header_snapshot'   => DfmeaService::buildHeaderSnapshot($header),
            'details_snapshot'  => DfmeaService::buildDetailsSnapshot($header),
        ]);

        // 8. Buat Approval Lengkap (Step 1 Checker Approved & Step 2 Dept Head Approved)
        DfmeaApproval::create([
            'dfmea_header_id' => $header->id,
            'user_id'         => $checker->id,
            'step'            => 1,
            'status'          => ApprovalStatus::APPROVED,
            'notes'           => 'Disetujui (Checker). Hasil verifikasi goniophotometer, thermal chamber, dan leak decay test memenuhi spesifikasi Toyota TMMIN.',
            'acted_at'        => now()->subDays(10),
            'created_at'      => now()->subDays(12),
            'updated_at'      => now()->subDays(10),
        ]);

        DfmeaApproval::create([
            'dfmea_header_id' => $header->id,
            'user_id'         => $deptHead->id,
            'step'            => 2,
            'status'          => ApprovalStatus::APPROVED,
            'notes'           => 'Disetujui secara final oleh Dept Head Product Engineering. Desain DFMEA valid dan diotorisasi rilis ke PFMEA.',
            'acted_at'        => now()->subDays(9),
            'created_at'      => now()->subDays(12),
            'updated_at'      => now()->subDays(9),
        ]);

        $this->command->info("Dokumen DFMEA Lengkap berhasil dibuat:");
        $this->command->info("- ID: {$header->id}");
        $this->command->info("- Nomor: {$header->document_number}");
        $this->command->info("- Part: {$header->part_name} ({$header->part_number})");
        $this->command->info("- Customer: {$header->customer_name}");
        $this->command->info("- Model: {$header->model}");
        $this->command->info("- Revisi: {$header->revision} (Dengan riwayat No Rev, Rev 01, Rev 02 & full snapshots)");
        $this->command->info("- Detail: 10 item functions & failure analysis baris lengkap");
        $this->command->info("- Approvals: Step 1 ({$checker->name}) & Step 2 ({$deptHead->name}) Full Approved");
    }
}
