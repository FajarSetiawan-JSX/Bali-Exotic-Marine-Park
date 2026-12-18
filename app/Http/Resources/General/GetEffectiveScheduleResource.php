<?php

namespace App\Http\Resources\General;

use App\Models\AssignSupervisor;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class GetEffectiveScheduleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $user = Auth::user();
        $level = $user?->getlevel();
        $position = $user?->getposition();
        $division = $user?->getdivision();
        $supervisedDivisionIds = $level === 2
            ? AssignSupervisor::where('user_id', $user->id)->pluck('division_id')
            : collect();

        return [
            'id' => $this->id,
            'month' => $this->month,
            'date' => $this->date->map(function ($date) use ($level, $position, $division, $supervisedDivisionIds) {
                $schedules = $date->schedule;

                if ($level === 2) {
                    $schedules = $schedules->filter(function ($schedule) use ($supervisedDivisionIds) {
                        $divisionId = $schedule->templete?->user?->divisionPosition?->divisionPosition?->division?->id;

                        return $divisionId !== null && $supervisedDivisionIds->contains($divisionId);
                    });
                } elseif ($level === 3 && $position !== 'Admin HRD') {
                    $schedules = $schedules->filter(function ($schedule) use ($division) {
                        $scheduleDivision = $schedule->templete?->user?->divisionPosition?->divisionPosition?->division?->name;

                        return $division !== null && $scheduleDivision === $division;
                    });
                }

                return [
                    'id' => $date->id,
                    'date' => $date->date,
                    'schedule' => $schedules->values()->map(function ($schedule) {
                        $templete = $schedule->effectiveTemplete();
                        $show = false;
                        if ($templete->user->getrole() == 'Head') {
                            if ($schedule->absen?->approve?->acknowledged?->acknowledged) {
                                $show = true;
                            }
                        } else {
                            if ($schedule->absen?->approve?->approve) {
                                $show = true;
                            }
                        }
                        return [
                            'id' => $schedule->id,
                            'absence' => $schedule?->absen ? [
                                'id' => $schedule->absen->id,
                                'reason' => $schedule->absen->reason?->name,
                                'information' => $schedule->absen->information ?? null,
                                'img' => $schedule->absen->img ?? null,
                                'show' => $show,
                                'approve' => $schedule->absen?->approve ? [
                                    'id' => $schedule->absen?->approve?->id,
                                    'approve' => $schedule->absen?->approve?->approve,
                                    'at' => $schedule->absen?->approve?->created_at,
                                    'acknowledged' => $schedule->absen?->approve?->acknowledged ?? null,
                                ] : null,
                            ] : null,
                            'templete' => $templete ? [
                                'id' => $templete->id,
                                'name' => $templete->name,
                                'user' => $templete->user ? [
                                    'id' => $templete->user->id,
                                    'name' => $templete->user->name,
                                    'division' => $templete->user->getdivision() ?? '',
                                    'position' => $templete->user->getposition() ?? '',
                                ] : null,
                                'time' => $templete->templetetime?->time ? [
                                    'name' => $templete->templetetime->time->name,
                                    'start' => $templete->templetetime->time->start,
                                    'end' => $templete->templetetime->time->end,
                                ] : null,
                            ] : null,
                        ];
                    }),
                ];
            }),
        ];
    }

}
