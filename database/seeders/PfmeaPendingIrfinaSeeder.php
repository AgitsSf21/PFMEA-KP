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

class PfmeaPendingIrfinaSeeder extends Seeder
{
    /**
     * Run database seeds to create 1 PFMEA document created by Ghradika where steps 1-5 are approved and step 6 (Irfina) is pending.
     *
     * @return void
     */
    public function run()
    {
        $year = date('Y');
        $docNumber = 'PFMEA/' . $year . '/094';

        // 1. Resolve Creator (Mas Ghradika Asmara Wrahat Sangka)
        $ghradika = User::where('username', 'ghradika.a')
            ->orWhere('email', 'ghradika.sangka@astra-juoku.com')
            ->orWhere('name', 'like', '%Ghradika%')
            ->first();

        if (!$ghradika) {
            $ghradika = User::first();
        }

        // 2. Hapus data jika nomor ini sudah ada
        $existing = PfmeaHeader::where('pfmea_number', $docNumber)->first();
        if ($existing) {
            $existing->failures()->delete();
            $existing->processes()->delete();
            $existing->revisionHistories()->delete();
            $existing->pfmeaApprovals()->delete();
            $existing->delete();
        }

        // 3. Buat Header PFMEA baru dengan creator Ghradika
        $header = PfmeaHeader::create([
            'pfmea_number'           => $docNumber,
            'company_name'           => 'PT Astra Juoku Indonesia',
            'plant_location'         => 'Plant 1 Karawang - Assembly Hall',
            'customer_name'          => 'PT Astra Daihatsu Motor',
            'model_year'             => 'D60B / All New Xenia 2026',
            'subject'                => 'Assembly Process Headlamp DRL Lens Housing LED',
            'pfmea_start'            => date('Y-m-d'),
            'pfmea_revision'         => date('Y-m-d'),
            'revision'               => '00',
            'revision_description'   => 'Initial process verification trial for final approval',
            'revision_category'      => 'New Project',
            'cross_functional'       => 'PE, QA, Produksi, ME, PPIC',
            'process_responsibility' => $ghradika->name,
            'confidentiality_level'  => 'Confidential',
            'type_doc'               => 'PFMEA',
            'status'                 => 'Waiting Approval',
            'approval_status'        => 'in_progress',
            'created_by'             => $ghradika->id,
            'current_step'           => 6,
            'is_completed'           => false,
        ]);

        // 4. Buat Process Function
        $process = PfmeaProcess::create([
            'pfmea_header_id'     => $header->id,
            'process_item'        => 'OP-30',
            'process_step'        => 'Robotic Dispensing Glue & Screw Tightening',
            'process_work'        => 'Automated Dispensing Hotmelt & Screw PCB Fixing',
            'function_of_process' => 'Menempelkan housing dan lens dengan presisi menggunakan robot dispensing',
            'function_of_product' => 'Mencegah penetrasi uap air (IP68) dan getaran saat kendaraan melaju',
            'function_of_work'    => 'Robot menembakkan seal glue merata dan mengencangkan screw dengan torsi standar',
        ]);

        // 5. Buat Failures & Countermeasures
        PfmeaFailures::create([
            'pfmea_header_id'        => $header->id,
            'process_id'             => $process->id,
            'failure_mode'           => 'Ketebalan glue dispensing tidak merata di area sudut lens',
            'failure_effect'         => 'Potensi rembesan air pada tes waterproof bertekanan tinggi',
            'severity'               => 7,
            'failure_cause'          => 'Fluktuasi viskositas glue akibat temperatur nozzle belum stabil',
            'current_prevention'     => 'Auto thermal heater sensor controller dengan alarm suhu standar',
            'occurrence'             => 2,
            'current_detection'      => 'Visual Camera Vision AOI Inspection & Air Leak Tester',
            'detection'              => 2,
            'pfmea_ap'               => 'L',
            'special_characteristics'=> 'Significant',
            'pfmea_rank'             => 'B',
            'prevention_action'      => 'Auto purge cycle dan continuous nozzle temperature logging',
            'detection_action'       => '100% automated vision camera inspection inline',
            'responsible_person'     => $ghradika->name,
            'target_completion'      => date('Y-m-d', strtotime('+7 days')),
            'status'                 => 'Open',
            'action_taken'           => 'Setting alarm limit temperatur nozzle & auto purge diimplementasikan',
            'completion_date'        => date('Y-m-d'),
        ]);

        // 6. Buat Approval Steps 1–6 (Step 1–5 APPROVED, Step 6 PENDING)
        $masters = PfmeaApprovalMaster::active()->orderBy('step')->get();
        $now = now();

        foreach ($masters as $master) {
            $isStep6 = ((int)$master->step === 6);

            PfmeaApproval::create([
                'pfmea_header_id'          => $header->id,
                'pfmea_approval_master_id' => $master->id,
                'step'                     => $master->step,
                'is_parallel'              => $master->is_parallel,
                'user_id'                  => $master->user_id,
                'status'                   => $isStep6 ? ApprovalStatus::PENDING : ApprovalStatus::APPROVED,
                'notes'                    => $isStep6 ? null : 'Approved by ' . ($master->user?->name ?? 'Approver'),
                'acted_at'                 => $isStep6 ? null : $now->copy()->subHours(6 - (int)$master->step),
            ]);
        }

        if (isset($this->command)) {
            $this->command->info("PFMEA {$docNumber} created successfully by {$ghradika->name} with Step 6 (Irfina Febianti) pending approval.");
        }
    }
}
