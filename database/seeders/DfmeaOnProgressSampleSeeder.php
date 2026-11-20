<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DfmeaHeader;
use App\Models\DfmeaDetail;
use App\Models\DfmeaApproval;
use App\Models\DfmeaRevisionHistory;
use App\Models\User;

class DfmeaOnProgressSampleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $year = date('Y');
        $count = DfmeaHeader::whereYear('created_at', $year)->count() + 1;
        $docNumber = 'DFMEA/' . $year . '/' . str_pad((string) $count, 3, '0', STR_PAD_LEFT);

        // Creator: Muhammad Ridwan or Admin
        $creator = User::where('username', 'ridwan.m')->first()
            ?? User::where('username', 'andreas.a')->first()
            ?? User::first();

        // Step 1: M. Ridwan (Check)
        $mRidwan = User::where('username', 'ridwan.m')->first() ?? $creator;

        // Step 2: Antony (Final Approval)
        $antony = User::where('username', 'antony')->first()
            ?? User::where('dept_id', 3)->where('position_id', 2)->first()
            ?? User::first();

        $header = DfmeaHeader::create([
            'document_number'        => $docNumber,
            'publish_date'           => date('Y-m-d'),
            'revision'               => '00',
            'revision_description'   => 'Initial design release for verification & prototype trial',
            'customer_name'          => 'PT Astra Daihatsu Motor',
            'part_name'              => 'Rear Combination Lamp Housing',
            'part_number'            => '35600-BZ010',
            'model'                  => 'D26A / All New Xenia 2026',
            'responsible_engineer'   => $creator->name,
            'status'                 => 'On Progress',
            'approval_status'        => 'in_progress',
            'created_by'             => $creator->id,
            'current_step'           => 2,
            'is_completed'           => false,
        ]);

        // Details
        DfmeaDetail::create([
            'dfmea_header_id'    => $header->id,
            'revision'           => '00',
            'item_function'      => 'Housing & Lens Ultrasonic Welding Joint',
            'requirement'        => 'Water ingress protection standard IP67',
            'failure_mode'       => 'Micro bonding gap along weld seam',
            'potential_effect'   => 'Moisture ingress causing internal lens fogging and circuit degradation',
            'severity'           => 7,
            'classification'     => 'Critical',
            'potential_cause'    => 'Minor horn amplitude deviation during ultrasonic welding cycle',
            'occurrence'         => 3,
            'current_prevention' => 'Standard energy director rib geometry per AJI-STD-04',
            'current_detection'  => '100% Air Leak Decay Test (limit 0.5 kPa/10s)',
            'detection'          => 3,
            'rpn'                => 63,
            'recommended_action' => 'Lock parameter recipe on ultrasonic generator with password control',
            'responsibility'     => 'PE Dept / ' . $creator->name,
            'target_date'        => date('Y-m-d', strtotime('+30 days')),
            'action_taken'       => 'Welding parameter recipe locked and validated',
            'severity_after'     => 7,
            'occurrence_after'   => 1,
            'detection_after'    => 2,
            'rpn_after'          => 14,
        ]);

        DfmeaDetail::create([
            'dfmea_header_id'    => $header->id,
            'revision'           => '00',
            'item_function'      => 'Vehicle Body Snap-Fit Mounting Boss',
            'requirement'        => 'Mounting pull-off retention force > 150 N',
            'failure_mode'       => 'Snap-fit hook fatigue crack under high vibration',
            'potential_effect'   => 'Loose rear lamp assembly causing rattle noise and alignment shift',
            'severity'           => 6,
            'classification'     => 'Major',
            'potential_cause'    => 'Stress concentration at snap-fit inner root radius R < 0.5 mm',
            'occurrence'         => 2,
            'current_prevention' => 'Root fillet radius specification R1.2 mm on mold drawing',
            'current_detection'  => 'CMM optical 3D scan on first article inspection',
            'detection'          => 2,
            'rpn'                => 24,
            'recommended_action' => 'Mold flow stress concentration analysis & 50G drop test validation',
            'responsibility'     => 'Design Dept / ' . $creator->name,
            'target_date'        => date('Y-m-d', strtotime('+30 days')),
            'action_taken'       => 'CAE drop test completed with zero fracture observed',
            'severity_after'     => 6,
            'occurrence_after'   => 1,
            'detection_after'    => 2,
            'rpn_after'          => 12,
        ]);

        // Step 1: Check (M. Ridwan) -> Approved
        DfmeaApproval::create([
            'dfmea_header_id' => $header->id,
            'user_id'         => $mRidwan->id,
            'step'            => 1,
            'status'          => 'approved',
            'acted_at'        => now()->subHours(2),
        ]);

        // Step 2: Final Approval (Antony) -> Pending (Menunggu diapprove)
        DfmeaApproval::create([
            'dfmea_header_id' => $header->id,
            'user_id'         => $antony->id,
            'step'            => 2,
            'status'          => 'pending',
            'acted_at'        => null,
        ]);

        // Revision History
        DfmeaRevisionHistory::create([
            'dfmea_header_id' => $header->id,
            'revision'        => '00',
            'description'     => 'Initial design release for verification & prototype trial',
            'engineer'        => $creator->name,
            'revision_date'   => date('Y-m-d'),
        ]);

        $this->command->info("Seeder DFMEA On Progress berhasil dibuat:");
        $this->command->info("- ID: {$header->id}");
        $this->command->info("- Nomor: {$header->document_number}");
        $this->command->info("- Part: {$header->part_name} ({$header->part_number})");
        $this->command->info("- Status: {$header->status} (Step 1 Approved, Step 2 Pending)");
        $this->command->info("- Approver Step 2 (Final): {$antony->name} ({$antony->username})");
    }
}
