<?php

namespace App\Http\Resources\Specific;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetPoolPlansResource extends JsonResource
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
            'basic_information_id' => $this->basic_information_id,
            'pool' => [
                'id' => $this->pool->id,
                'name' => $this->pool->name,
            ],
            'chlorine' => $this->chlorine,
            'soda' => $this->sodaAsh,
            'hcl' => $this->hcl,
            'Additional' => $this->additional ?? null,
            'officer' => [
                'name' => $this->basic->templete->user->name,
                'division' => $this->basic->templete->user->getdivision(),
                'profile' => $this->basic->templete->user->profile,
                'position' => $this->basic->templete->user->getposition()
            ]
        ];
    }
}
