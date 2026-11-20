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

class PfmeaWaitingRidwanIrfinaSeeder extends Seeder
{
    /**
     * Seed 2 sample PFMEA documents created by Mas Hadiid where:
     * - Step 1 (Dedy Sukma Saputra): APPROVED
     * - Step 2 (Jakaria): APPROVED
     * - Step 3 (Riky Sutriadi Putra): APPROVED
     * - Step 4 (Teguh Nur Tolib): APPROVED
     * - Step 5 (Ridwan Syarif): PENDING (Tersisa 1 dari 2)
     * - Step 6 (Irfina Febianti): PENDING (Tersisa 2 dari 2 - Final)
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

        // Resolve Creator: Mas Hadiid (Hadiid Putra Lokananta / PE Engineer)
        $hadid = User::where('username', 'hadiid.p')
            ->orWhere('email', 'hadiid.lokananta@astra-juoku.com')
            ->orWhere('name', 'like', '%Hadiid%')
            ->first() ?? User::first();
        $creatorId = $hadid?->id ?? 1;
        $creatorName = $hadid?->name ?? 'Hadiid Putra Lokananta';

        $docNumbers = [
            "PFMEA/{$year}/006",
            "PFMEA/{$year}/007",
            "PFMEA/{$year}/WR-001",
            "PFMEA/{$year}/WR-002",
        ];

        // Clean up previous instances if existing
        foreach ($docNumbers as $num) {
            $existing = PfmeaHeader::where('pfmea_number', $num)->first();
            if ($existing) {
                $existing->failures()->delete();
                $existing->processes()->delete();
                $existing->revisionHistories()->delete();
                $existing->pfmeaApprovals()->delete();
                $existing->delete();
            }
        }

        // =========================================================================
        // DOKUMEN 1: Headlamp Robotic Glue Dispensing & Assembly
        // =========================================================================
        $doc1 = PfmeaHeader::create([
            'pfmea_number'           => "PFMEA/{$year}/006",
            'company_name'           => 'PT Astra Juoku Indonesia',
            'plant_location'         => 'Plant 1 Karawang - Assembly Line 2',
            'customer_name'          => 'PT Astra Daihatsu Motor',
            'model_year'             => 'D26A / All New Xenia 2026',
            'subject'                => 'Headlamp Lens & Housing Robotic Hotmelt Glue Dispensing & Robotic Pressing Process',
            'pfmea_start'            => date('Y-m-d', strtotime('-15 days')),
            'pfmea_revision'         => date('Y-m-d'),
            'revision'               => 'No Rev',
            'revision_description'   => 'Dokumen rilis awal proses robotik hotmelt sealing (Original Release)',
            'revision_category'      => 'new',
            'cross_functional'       => 'PE, QA, Produksi, ME, PPIC',
            'process_responsibility' => $creatorName,
            'confidentiality_level'  => 'Confidential',
            'type_doc'               => 'PFMEA',
            'status'                 => 'Waiting Approval',
            'approval_status'        => ApprovalStatus::PENDING,
            'created_by'             => $creatorId,
            'current_step'           => 5,
            'is_completed'           => false,
        ]);

        $proc1 = PfmeaProcess::create([
            'pfmea_header_id'     => $doc1->id,
            'process_item'        => 'OP-10',
            'process_step'        => 'Robotic Polyurethane Adhesive Dispensing',
            'process_work'        => 'Aplikasi lem otomatis menggunakan robot 6-axis sepanjang alur seal housing headlamp',
            'function_of_process' => 'Mendistribusikan lem dengan ketebalan 3.2 mm ± 0.3 mm secara kontinu tanpa void/bubble',
            'function_of_product' => 'Menjamin ketahanan kedap air standar IP67 dan daya rekat termal -40°C s.d 120°C',
            'function_of_work'    => 'Operator meletakkan housing pada rotary jig dan menekan start sensor optical curtain',
        ]);

        PfmeaFailures::create([
            'pfmea_header_id'        => $doc1->id,
            'process_id'             => $proc1->id,
            'failure_mode'           => 'Volume lem tidak merata / gap putus pada radius sudut tajam housing',
            'failure_effect'         => 'Kebocoran air saat pengetesan high-pressure water spray test sehingga headlamp berembun',
            'severity'               => 7,
            'failure_cause'          => 'Fluktuasi viskositas lem akibat suhu dispensing drum turun di bawah 175°C',
            'current_prevention'     => 'PID temperature controller dengan thermocouple ganda pada nozzle & heater drum',
            'occurrence'             => 3,
            'current_detection'      => 'Kamera high-speed 3D vision system verifikasi profil continuous bead lem 100%',
            'detection'              => 2,
            'pfmea_ap'               => 'M',
            'special_characteristics'=> 'Critical',
            'pfmea_rank'             => 'A',
            'prevention_action'      => 'Pemasangan mass flow meter inline closed-loop control auto compensation',
            'detection_action'       => 'Auto reject gate interlock jika volume lem di bawah batas minimum limit 2.9 mm',
            'responsible_person'     => $creatorName,
            'target_completion'      => date('Y-m-d', strtotime('+10 days')),
            'status'                 => 'Open',
        ]);

        PfmeaRevisionHistory::create([
            'pfmea_header_id'   => $doc1->id,
            'revision'          => 'No Rev',
            'description'       => 'Dokumen rilis awal (Original Release)',
            'revision_category' => 'new',
            'engineer'          => $creatorName,
            'revision_date'     => date('Y-m-d', strtotime('-15 days')),
            'is_processed'      => true,
        ]);

        // Seed approvals: Step 1-4 Approved, Step 5-6 Pending
        foreach ($masters as $master) {
            $status = ApprovalStatus::PENDING;
            $actedAt = null;
            $notes = null;

            if ($master->step === 1) {
                $status = ApprovalStatus::APPROVED;
                $actedAt = now()->subDays(4);
                $notes = 'Parameter proses dan kontrol safety welding sudah sesuai spesifikasi AJI.';
            } elseif ($master->step === 2) {
                $status = ApprovalStatus::APPROVED;
                $actedAt = now()->subDays(3);
                $notes = 'Kapasitas lini dan alur operator sudah sinkron dengan standar kerja produksi.';
            } elseif ($master->step === 3) {
                $status = ApprovalStatus::APPROVED;
                $actedAt = now()->subDays(2);
                $notes = 'Material flow dan ketersediaan part pendukung sudah tervalidasi.';
            } elseif ($master->step === 4) {
                $status = ApprovalStatus::APPROVED;
                $actedAt = now()->subDays(1);
                $notes = 'Kriteria evaluasi inspeksi kualitas dan leak test sudah diverifikasi OK.';
            }

            PfmeaApproval::create([
                'pfmea_header_id'          => $doc1->id,
                'pfmea_approval_master_id' => $master->id,
                'step'                     => $master->step,
                'is_parallel'              => $master->is_parallel,
                'user_id'                  => $master->user_id,
                'status'                   => $status,
                'notes'                    => $notes,
                'acted_at'                 => $actedAt,
            ]);
        }

        // =========================================================================
        // DOKUMEN 2: Rear Combination Lamp Ultrasonic Welding & Leak Test
        // =========================================================================
        $doc2 = PfmeaHeader::create([
            'pfmea_number'           => "PFMEA/{$year}/007",
            'company_name'           => 'PT Astra Juoku Indonesia',
            'plant_location'         => 'Plant 1 Karawang - Assembly Line 3',
            'customer_name'          => 'PT Toyota Motor Manufacturing Indonesia',
            'model_year'             => 'D74A / All New Yaris Cross 2026',
            'subject'                => 'Rear Combination Lamp Inner Lens Ultrasonic Welding & 100% Decay Air Leak Test',
            'pfmea_start'            => date('Y-m-d', strtotime('-12 days')),
            'pfmea_revision'         => date('Y-m-d'),
            'revision'               => 'No Rev',
            'revision_description'   => 'Dokumen rilis awal proses ultrasonic inner lens welding (Original Release)',
            'revision_category'      => 'new',
            'cross_functional'       => 'PE, QA, Produksi, ME, PPIC',
            'process_responsibility' => $creatorName,
            'confidentiality_level'  => 'Confidential',
            'type_doc'               => 'PFMEA',
            'status'                 => 'Waiting Approval',
            'approval_status'        => ApprovalStatus::PENDING,
            'created_by'             => $creatorId,
            'current_step'           => 5,
            'is_completed'           => false,
        ]);

        $proc2 = PfmeaProcess::create([
            'pfmea_header_id'     => $doc2->id,
            'process_item'        => 'OP-20',
            'process_step'        => 'Ultrasonic Inner Lens Fusion Welding',
            'process_work'        => 'Pengelasan inner red lens pada housing reflector menggunakan mesin ultrasonic horn 20 kHz',
            'function_of_process' => 'Menyatukan inner lens dan housing reflector dengan energi 850 Joule ± 50 Joule',
            'function_of_product' => 'Memastikan distribusi cahaya lampu rem seragam dan kokoh terhadap getaran vibrasi 10G',
            'function_of_work'    => 'Operator menempatkan sub-assembly pada nest fixture dan menekan tombol dua tangan (two-hand control)',
        ]);

        PfmeaFailures::create([
            'pfmea_header_id'        => $doc2->id,
            'process_id'             => $proc2->id,
            'failure_mode'           => 'Inner lens goyang / retak halus (micro crack) pada titik energi concentrator horn',
            'failure_effect'         => 'Pola pencahayaan rem tidak fokus dan timbul suara rattling saat kendaraan melaju',
            'severity'               => 6,
            'failure_cause'          => 'Tekanan pneumatic horn tidak stabil atau wearout pada permukaan titanium booster horn',
            'current_prevention'     => 'Digital pressure regulator dengan auto interlock cutoff jika tekanan drop di bawah 4.5 bar',
            'occurrence'             => 2,
            'current_detection'      => 'Sampling visual 5 pcs per lot dan pengetesan drop impact fixture',
            'detection'              => 3,
            'pfmea_ap'               => 'M',
            'special_characteristics'=> 'Major',
            'pfmea_rank'             => 'B',
            'prevention_action'      => 'Pemasangan laser displacement sensor verifikasi depth collapse pengelasan 0.85 mm',
            'detection_action'       => '100% Differential pressure decay leak testing dengan sensitivitas 0.2 kPa',
            'responsible_person'     => $creatorName,
            'target_completion'      => date('Y-m-d', strtotime('+12 days')),
            'status'                 => 'Open',
        ]);

        PfmeaRevisionHistory::create([
            'pfmea_header_id'   => $doc2->id,
            'revision'          => 'No Rev',
            'description'       => 'Dokumen rilis awal (Original Release)',
            'revision_category' => 'new',
            'engineer'          => $creatorName,
            'revision_date'     => date('Y-m-d', strtotime('-12 days')),
            'is_processed'      => true,
        ]);

        // Seed approvals: Step 1-4 Approved, Step 5-6 Pending
        foreach ($masters as $master) {
            $status = ApprovalStatus::PENDING;
            $actedAt = null;
            $notes = null;

            if ($master->step === 1) {
                $status = ApprovalStatus::APPROVED;
                $actedAt = now()->subDays(4);
                $notes = 'Desain welding horn dan parameter energi ultrasonik tervalidasi OK.';
            } elseif ($master->step === 2) {
                $status = ApprovalStatus::APPROVED;
                $actedAt = now()->subDays(3);
                $notes = 'Cycle time OP-20 sesuai target line balancing produksi (45 detik).';
            } elseif ($master->step === 3) {
                $status = ApprovalStatus::APPROVED;
                $actedAt = now()->subDays(2);
                $notes = 'Kesiapan pasokan inner lens dan kitting box telah terverifikasi.';
            } elseif ($master->step === 4) {
                $status = ApprovalStatus::APPROVED;
                $actedAt = now()->subDays(1);
                $notes = 'Hasil uji fotometri dan leak decay memenuhi standar OEM Toyota.';
            }

            PfmeaApproval::create([
                'pfmea_header_id'          => $doc2->id,
                'pfmea_approval_master_id' => $master->id,
                'step'                     => $master->step,
                'is_parallel'              => $master->is_parallel,
                'user_id'                  => $master->user_id,
                'status'                   => $status,
                'notes'                    => $notes,
                'acted_at'                 => $actedAt,
            ]);
        }

        $this->command->info("==========================================================================");
        $this->command->info("2 Dokumen PFMEA Buatan Mas Hadiid (Tersisa Approval Pak Ridwan & Bu Irfina) Berhasil Dibuat!");
        $this->command->info("1. {$doc1->pfmea_number} -> Waiting Approval (Step 1-4 Approved, Menunggu Step 5: Pak Ridwan & Step 6: Bu Irfina)");
        $this->command->info("2. {$doc2->pfmea_number} -> Waiting Approval (Step 1-4 Approved, Menunggu Step 5: Pak Ridwan & Step 6: Bu Irfina)");
    }
}

