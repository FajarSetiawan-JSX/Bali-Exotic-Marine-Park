<?php

namespace App\Http\Resources\General;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetAbsencesResource extends JsonResource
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
            'at' => $this->created_at,
            'schedule' => [
                'id' => $this->schedule?->id,
                'date' => $this->schedule?->date?->date,
                'templete' => [
                    'id' => $this->schedule?->templete?->id,
                    'name' => $this->schedule?->templete?->name,
                    'user' => [
                        'id' => $this->schedule?->templete?->user?->id,
                        'name' => $this->schedule?->templete?->user?->name,
                        'profile' => $this->schedule?->templete?->user?->profile ?? null,
                        'division' => $this->schedule?->templete?->user?->getdivision(),
                        'position' => $this->schedule?->templete?->user?->getposition(),
                    ],
                    'templetetime' => [
                        'id' => $this->schedule?->templete?->templetetime?->id,
                        'time' => $this->schedule?->templete?->templetetime?->time ? [
                            'name' => $this->schedule->templete->templetetime->time->name,
                            'start' => $this->schedule->templete->templetetime->time->start,
                            'end' => $this->schedule->templete->templetetime->time->end,
                        ] : null,
                    ],
                ],
            ],
            'reason' => [
                'id' => $this->reason?->id,
                'reason' => $this->reason?->name,
            ],
            'additional' => $this->information,
            'img' => $this->img ?? null,
            'approve' => $this->approve ? [
                'id' => $this->approve?->id,
                'approve' => $this->approve?->approve,
                'at' => $this->approve?->created_at,
                'acknowledged' => $this->approve?->acknowledged ? [
                    'id' => $this->approve?->acknowledged?->id,
                    'acknowledged' => $this->approve?->acknowledged?->acknowledged,
                    'at' => $this->approve?->acknowledged?->created_at,
                ] : null,
            ] : null,
        ];
    }
}
