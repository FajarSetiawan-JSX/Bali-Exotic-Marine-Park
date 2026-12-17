<?php

namespace App\Http\Resources\Specific;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetCbcsResource extends JsonResource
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
            'basic' => $this->basic,
            'mamal' => $this->mammal->name,
            'blood' => $this->bloodCheck->name,
            'rbc' => $this->rbc,
            'hct' => $this->hct,
            'hgb' => $this->hgb,
            'mcv' => $this->mcv,
            'mch' => $this->mch,
            'mchc' => $this->mchc,
            'rdw' => $this->rdw,
            'retic_percent' => $this->retic_percent,
            'retic' => $this->retic,
            'wbc' => $this->wbc,
            'neu_percent' => $this->neu_percent,
            'lym_percent' => $this->lym_percent,
            'mono_percent' => $this->mono_percent,
            'eos_percent' => $this->eos_percent,
            'baso_percent' => $this->baso_percent,
            'neu' => $this->neu,
            'lym' => $this->lym,
            'mono' => $this->mono,
            'eos' => $this->eos,
            'baso' => $this->baso,
            'plt' => $this->plt,
            'mpv' => $this->mpv,
            'pdw' => $this->pdw,
            'pct' => $this->pct,
            'note' => $this->note ?? null,
            'img' => $this->img ?? null,
            'date' => $this->basic->date->date,
            'approval' => $this?->approval ? [
                'id' => $this->approval->id,
                'by' => $this->approval->userdivisionposition->user->name,
                'position' => $this->approval->userdivisionposition->user->getposition(),
                'at' => $this->approval->created_at,
                'acknowledged' => $this->approval?->acknowledged ? [
                    'id' => $this->approval->acknowledged->id,
                    'acknowledged' => $this->approval->acknowledged->acknowledged,
                    'by' => $this->approval->acknowledged->supervisor->user->name,
                    'position' => $this->approval->acknowledged->supervisor->user->getposition(),
                    'at' => $this->approval->acknowledged->created_at,
                ] : null,
            ] : null,
        ];
    }
}
