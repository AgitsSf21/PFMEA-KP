<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Department;
use App\Models\DetailDepartement;
use App\Models\DfmeaApproval;
use App\Models\DfmeaHeader;
use App\Models\PfmeaApproval;
use App\Models\PfmeaApprovalMaster;
use App\Models\PfmeaHeader;
use App\Models\Pica;
use App\Models\PicaApproval;
use App\Models\PicaApprovalMaster;
use App\Models\Position;
use App\Models\QcpcApproval;
use App\Models\QcpcHeader;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DynamicApprovalRoleAndDepartmentTest extends TestCase
{
    use DatabaseTransactions;

    public function test_dynamic_approval_label_with_position_and_department(): void
    {
        $dept = new Department(['code' => 'PE', 'name' => 'Production Engineering']);
        $pos  = new Position(['code' => 'SH', 'position' => 'Section Head']);

        $user = new User([
            'id'       => 9991,
            'name'     => 'Ridwan Syarif',
            'username' => 'test.ridwan.s',
            'email'    => 'test.ridwan.s@astra-juoku.com',
        ]);
        $user->setRelation('department', $dept);
        $user->setRelation('position', $pos);

        $approval = new PfmeaApproval([
            'step'    => 5,
            'user_id' => $user->id,
            'status'  => 'pending',
        ]);
        $approval->setRelation('user', $user);

        $this->assertEquals('Section Head Production Engineering', $user->formatted_role);
        $this->assertEquals('Section Head Production Engineering', $approval->dynamic_role);
        $this->assertEquals('Step 5 - Ridwan Syarif (Section Head Production Engineering)', $approval->dynamic_step_title);
    }

    public function test_dynamic_approval_label_fallback_when_user_has_detail_department(): void
    {
        $detailDept = new DetailDepartement([
            'code'           => 'PEME',
            'name'           => 'Process Engineering & ME',
            'departement_id' => 1,
        ]);
        $pos = new Position(['code' => 'DH', 'position' => 'Dept Head']);

        $user = new User([
            'id'       => 9992,
            'name'     => 'Irfina Febianti',
            'username' => 'test.irfina.f',
            'email'    => 'test.irfina.f@astra-juoku.com',
        ]);
        $user->setRelation('detail_department', $detailDept);
        $user->setRelation('position', $pos);

        $approval = new PfmeaApproval([
            'step'    => 6,
            'user_id' => $user->id,
            'status'  => 'pending',
        ]);
        $approval->setRelation('user', $user);

        $this->assertEquals('Dept Head Process Engineering & ME', $user->formatted_role);
        $this->assertEquals('Step 6 - Irfina Febianti (Dept Head Process Engineering & ME)', $approval->dynamic_step_title);
    }

    public function test_dynamic_approval_label_across_dfmea_qcpc_and_pica(): void
    {
        $dept = new Department(['code' => 'QA', 'name' => 'Quality Assurance']);
        $pos  = new Position(['code' => 'SPV', 'position' => 'Supervisor']);

        $user = new User([
            'id'       => 9993,
            'name'     => 'Teguh Nur Tolib',
            'username' => 'test.teguh.n',
            'email'    => 'test.teguh.n@astra-juoku.com',
        ]);
        $user->setRelation('department', $dept);
        $user->setRelation('position', $pos);

        $dfmeaApproval = new DfmeaApproval([
            'step'    => 1,
            'user_id' => $user->id,
            'status'  => 'pending',
        ]);
        $dfmeaApproval->setRelation('user', $user);
        $this->assertEquals('Step 1 - Teguh Nur Tolib (Supervisor Quality Assurance)', $dfmeaApproval->dynamic_step_title);

        $qcpcApproval = new QcpcApproval([
            'step'    => 1,
            'user_id' => $user->id,
            'status'  => 'pending',
        ]);
        $qcpcApproval->setRelation('user', $user);
        $this->assertEquals('Step 1 - Teguh Nur Tolib (Supervisor Quality Assurance)', $qcpcApproval->dynamic_step_title);

        $picaApproval = new PicaApproval([
            'order'   => 1,
            'user_id' => $user->id,
            'status'  => 'pending',
        ]);
        $picaApproval->setRelation('user', $user);
        $this->assertEquals('Check - Teguh Nur Tolib (Supervisor Quality Assurance)', $picaApproval->dynamic_step_title);
    }

    public function test_dynamic_approval_label_fallback_when_user_is_null_or_unassigned(): void
    {
        $master = new PfmeaApprovalMaster([
            'step'      => 1,
            'label'     => 'Step 1 - Initial Checker',
            'user_id'   => null,
            'is_active' => true,
        ]);

        $approval = new PfmeaApproval([
            'step'    => 1,
            'user_id' => null,
            'status'  => 'pending',
        ]);
        $approval->setRelation('master', $master);

        $this->assertEquals('Step 1 - Initial Checker', $approval->dynamic_step_title);
    }
}
