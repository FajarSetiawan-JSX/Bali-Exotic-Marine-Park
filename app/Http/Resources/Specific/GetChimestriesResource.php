<?php

namespace App\Http\Resources\Specific;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetChimestriesResource extends JsonResource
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
            'alb' => $this->alb,
            'alp' => $this->alp,
            'alt' => $this->alt,
            'amy' => $this->amy,
            'tbil' => $this->tbil,
            'bun' => $this->bun,
            'ca' => $this->ca,
            'phos' => $this->phos,
            'cre' => $this->cre,
            'glu' => $this->glu,
            'na_plus' => $this->na_plus,
            'k_plus' => $this->k_plus,
            'tp' => $this->tp,
            'glob' => $this->glob,
            'hem' => $this->hem,
            'lip' => $this->lip,
            'ict' => $this->ict,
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
                    'at' => $this->approval->acknowledged->updated_at,
                ] : null,
            ] : null,
        ];
    }
}
