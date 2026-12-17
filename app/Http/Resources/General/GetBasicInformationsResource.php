<?php

namespace App\Http\Resources\General;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetBasicInformationsResource extends JsonResource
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
            'name' => $this->templete->user->name,
            'profile' => $this->templete->user->profile ?? null,
            'division' => $this->templete->user->getdivision(),
            'position' => $this->templete->user->getposition(),
            'templete' => $this->templete->name,
            'time' => $this->templete->templetetime->time,
            'date' => $this->date->date,
            'handover' => $this->handover,
            'detail' => $this->additional->detail ?? null,
            'done_at' => $this->updated_at,
            'done' => $this->done,
            'approve' => $this?->approval ? [
                'id' => $this->approval->id,
                'approved' => $this->approval->approved,
                'by' => $this->approval->approve->user->name,
                'position' => $this->approval->approve->user->getposition(),
                'at' => $this->approval->created_at,
                'acknowledged' => $this->approval?->acknowledged ? [
                    'id' => $this->approval->acknowledged->id,
                    'by' => $this->approval->acknowledged->supervisor->user->name,
                    'at' => $this->approval->acknowledged->created_at
                ] : null,
            ] : null,
        ];
    }
}
