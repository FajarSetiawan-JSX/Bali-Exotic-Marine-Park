<?php

namespace App\Http\Resources\Specific;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetDietPlansResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $approve = $this?->approve->last();

        $execute = $approve?->execute;

        return [
            'id' => $this->id,
            'officer' => $this->basic?->templete?->user?->name,
            'mamal_id' => $this->mamal?->id,
            'mamal' => $this->mamal?->name,
            'date' => $this->basic?->date?->date,
            'gelatin' => $this->gelatin,
            'selar' => $this->selar,
            'layang' => $this->layang,
            'approval' => $approve ? [
                'officer' => $approve->basic?->templete?->user?->name,
                'date' => $approve->basic?->date?->date,
                'revised' => $approve->revised,
                'approve' => $approve->approve,
                'execute' => $execute ? [
                    'officer' => $execute->basic?->templete?->user?->name,
                    'date' => $execute->basic?->date?->date,
                    'gelatin' => $execute->gelatin,
                    'selar' => $execute->selar,
                    'layang' => $execute->layang,
                    'total' => $execute->total,
                ] : null,
            ] : null,
            'allow' => $approve !== null,
        ];
    }
}
