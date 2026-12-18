<?php

use App\Http\Resources\General\GetEffectiveScheduleResource;
use App\Models\Date;
use App\Models\Month;
use App\Models\Reschedule;
use App\Models\RescheduleAcknowledged;
use App\Models\RescheduleApprove;
use App\Models\Schedule;
use App\Models\Templete;
use App\Models\User;
use Illuminate\Http\Request;
use Tests\TestCase;

uses(TestCase::class);

it('waits for head reschedule approval and acknowledgement before changing the effective schedule', function () {
    $effectiveTemplateId = function (
        string $requesterRole,
        ?string $approval,
        bool $acknowledged,
        bool $scheduleIsRescheduleTo = false
    ): int {
        $makeUser = function (string $role): User {
            $user = new class extends User {
                public string $testRole;

                public function getrole(): ?string
                {
                    return $this->testRole;
                }

                public function getdivision(): ?string
                {
                    return 'Test Division';
                }

                public function getposition(): ?string
                {
                    return 'Test Position';
                }
            };
            $user->setAttribute('id', 1);
            $user->setAttribute('name', 'Test User');
            $user->testRole = $role;

            return $user;
        };

        $makeTemplate = function (int $id, string $name, string $role) use ($makeUser): Templete {
            $templete = new Templete();
            $templete->setAttribute('id', $id);
            $templete->setAttribute('name', $name);
            $templete->setRelation('user', $makeUser($role));
            $templete->setRelation('templetetime', null);

            return $templete;
        };

        $sourceSchedule = new Schedule();
        $sourceSchedule->setAttribute('id', 10);
        $sourceSchedule->setRelation('templete', $makeTemplate(100, 'Original', $requesterRole));
        $sourceSchedule->setRelation('absen', null);
        $sourceSchedule->setRelation('reschedulefrom', collect());
        $sourceSchedule->setRelation('rescheduleto', collect());

        $targetSchedule = new Schedule();
        $targetSchedule->setAttribute('id', 20);
        $targetSchedule->setRelation('templete', $makeTemplate(200, 'Target', 'Employee'));
        $targetSchedule->setRelation('absen', null);
        $targetSchedule->setRelation('reschedulefrom', collect());
        $targetSchedule->setRelation('rescheduleto', collect());

        $acknowledgement = new RescheduleAcknowledged();
        $acknowledgement->setAttribute('acknowledged', $acknowledged);

        $approve = new RescheduleApprove();
        $approve->setAttribute('approve', $approval);
        $approve->setRelation('acknowledged', $acknowledgement);

        $reschedule = new Reschedule();
        $reschedule->setRelation('from', $sourceSchedule);
        $reschedule->setRelation('to', $targetSchedule);
        $reschedule->setRelation('approve', $approve);

        $sourceSchedule->setRelation('reschedulefrom', collect([$reschedule]));
        $targetSchedule->setRelation('rescheduleto', collect([$reschedule]));

        $date = new Date();
        $date->setAttribute('id', 1);
        $date->setAttribute('date', '2026-12-01');
        $schedule = $scheduleIsRescheduleTo ? $targetSchedule : $sourceSchedule;
        $date->setRelation('schedule', collect([$schedule]));

        $month = new Month();
        $month->setAttribute('id', 1);
        $month->setAttribute('month', '2026-12');
        $month->setRelation('date', collect([$date]));

        $data = (new GetEffectiveScheduleResource($month))->toArray(Request::create('/'));

        return $data['date']->first()['schedule']->first()['templete']['id'];
    };

    expect($effectiveTemplateId('Head', 'approved', false))->toBe(100)
        ->and($effectiveTemplateId('Head', null, true))->toBe(100)
        ->and($effectiveTemplateId('Head', 'approved', true))->toBe(200)
        ->and($effectiveTemplateId('Head', 'approved', false, true))->toBe(200)
        ->and($effectiveTemplateId('Head', 'approved', true, true))->toBe(100)
        ->and($effectiveTemplateId('Employee', 'approved', false))->toBe(200)
        ->and($effectiveTemplateId('Employee', 'approved', false, true))->toBe(100);
});
