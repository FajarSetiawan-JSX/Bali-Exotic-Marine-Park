<?php

namespace App\Http\Resources\General;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetReschedulesResource extends JsonResource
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
            'from' => [
                'id' => $this->from->id,
                'date' => $this->from->date->date,
                'templete' => [
                    'id' => $this->from->templete->id,
                    'name' => $this->from->templete->name,
                    'user' => [
                        'id' => $this->from->templete->user->id,
                        'name' => $this->from->templete->user->name,
                        'profile' => $this->from->templete->user->profile ?? null,
                        'division' => $this->from->templete->user->getdivision() ?? null,
                        'position' => $this->from->templete->user->getposition() ?? null,
                    ],
                    'templetetime' => [
                        'id' => $this->from->templete->templetetime?->id,
                        'time' => $this->from->templete->templetetime?->time,
                    ],
                ],
            ],
            'to' => [
                'id' => $this->to->id,
                'date' => $this->to->date->date,
                'templete' => [
                    'id' => $this->to->templete->id,
                    'name' => $this->to->templete->name,
                    'user' => [
                        'id' => $this->to->templete->user->id,
                        'name' => $this->to->templete->user->name,
                        'profile' => $this->to->templete->user->profile ?? null,
                        'division' => $this->to->templete->user->getdivision() ?? null,
                        'position' => $this->to->templete->user->getposition() ?? null,
                    ],
                    'templetetime' => [
                        'id' => $this->to->templete->templetetime?->id,
                        'time' => $this->to->templete->templetetime?->time,
                    ],
                ],
            ],
            'reason' => $this->reason->id,
            'note' => $this->note,
            'text' => $this->reason->name . ' ' . $this->note ?? '',
            'img' => $this->img,
            'at' => $this->created_at,
            'approve' => [
                'id' => $this->approve->id,
                'approve' => $this->approve->approve,
                'by' => $this->approve->userDivisionPosition->user->name,
                'at' => $this->approve->created_at,
                'acknowledged' => $this->approve?->acknowledged ? [
                    'id' => $this->approve->acknowledged->id,
                    'by' => $this->approve->acknowledged->spv->user->name,
                    'at' => $this->approve->acknowledged->updated_at,
                    'acknowledged' => $this->approve->acknowledged->acknowledged,
                ] : null,
            ],
        ];
    }
}
