<?php

namespace App\Http\Resources\General;

use App\Models\AssignSupervisor;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

use function PHPSTORM_META\map;

class GetMonthResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'month' => $this->month,
            'date' => $this->date->map(function ($item) {
                return [
                    'id' => $item->id,
                    'date' => $item->date,
                    'schedule' => $item->schedule->map(function ($schedule) {
                        return [
                            'id' => $schedule->id,
                            'templete' => [
                                'id' => $schedule->templete->id,
                                'name' => $schedule->templete->name,
                                'work' => $schedule->templete->divisionworktime,
                                'user' => [
                                    'id' => $schedule->templete->user->id,
                                    'name' => $schedule->templete->user->name,
                                    'profile' => $schedule->templete->user->profile ?? null,
                                    'division' => $schedule->templete->user->getdivision() ?? null,
                                    'position' => $schedule->templete->user->getposition() ?? null,
                                ],
                                'start' => $schedule->templete->templetetime?->time->start ?? null,
                                'end' => $schedule->templete->templetetime?->time->end ?? null,
                            ],
                        ];
                    }),
                ];
            }),
        ];
    }
}
