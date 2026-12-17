<?php

namespace App\Http\Resources\General;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetBasicInformationResource extends JsonResource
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
            'user' => $this->templete->user->name,
            'division' => $this->templete->user->getdivision(),
            'position' => $this->templete->user->getposition(),
            'templete' => $this->templete->name,
            'time' => $this->templete->templetetime->time,
            'date' => $this->date,
            'handover' => $this->handover,
            'detail' => $this->additional->detail ?? null,
            'tanggal' => $this->created_at,
            'done' => $this->done,
            'at' => $this->done ? $this->updated_at : null,
            'approve' => $this?->approval ? [
                'id' => $this->approval->id,
                'by' => $this->approval->approve->user->name,
                'position' => $this->approve->user->getposition(),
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
